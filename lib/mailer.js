'use strict';

const fs = require('fs');
const path = require('path');
const multer = require('multer');
const nodemailer = require('nodemailer');
const { getDatabaseConnection, saveLead, updateLeadMailStatus } = require('./db');

const ALLOWED_RESUME_EXTS = new Set([
  '.pdf',
  '.doc',
  '.docx',
  '.jpg',
  '.jpeg',
  '.png',
  '.gif',
  '.mp3',
  '.mp4',
  '.wav',
]);

function clean(value) {
  return String(value ?? '')
    .replace(/<[^>]*>/g, '')
    .trim();
}

function isValidEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function appendMailLog(rootDir, line) {
  try {
    const stamp = new Date().toISOString().replace('T', ' ').slice(0, 19);
    fs.appendFileSync(path.join(rootDir, 'mail.log'), `${stamp} | ${line}\n`, 'utf8');
  } catch (_) {
    // ignore log errors
  }
}

function normalizeArray(val) {
  if (val === undefined || val === null) return [];
  const arr = Array.isArray(val) ? val : [val];
  return arr.map(clean).filter(Boolean);
}

function validateAndBuildSubmission(body, file, cfg) {
  const formType = clean(body.form_type || 'contact');
  const firstName = clean(body.first_name);
  const lastName = clean(body.last_name);
  const email = clean(body.email);
  const phone = clean(body.phone);
  const company = clean(body.company);
  const providedMessage = clean(body.message);
  let message = providedMessage;

  const isCareer = formType === 'career';
  const isWebinar = formType === 'webinar';

  if (isCareer) {
    message = `Job application: ${clean(body.job_title)}\nDate of birth: ${clean(body.date_of_birth)}`;
  }
  if (isWebinar) {
    message = `Webinar registration: ${clean(body.webinar_title)}`;
  }

  const lendperfect = normalizeArray(body.lendperfect || body['lendperfect[]']);
  const otherProducts = normalizeArray(body.other_products || body['other_products[]']);
  const services = normalizeArray(body.services || body['services[]']);

  const selectedInterests = [];
  if (lendperfect.length) selectedInterests.push(`LENDperfect: ${lendperfect.join(', ')}`);
  if (otherProducts.length) selectedInterests.push(`Other Products: ${otherProducts.join(', ')}`);
  if (services.length) selectedInterests.push(`Services: ${services.join(', ')}`);

  const isQuoteRequest = selectedInterests.length > 0 || ['quote', 'demo'].includes(formType);

  if (!message) {
    message = selectedInterests.length
      ? `Get Quote Request:\n${selectedInterests.join('\n')}`
      : 'Get Quote Request (General Inquiry / Product Demo)';
  } else if (selectedInterests.length) {
    message = `Selected Products/Services:\n${selectedInterests.join('\n')}\n\nClient Requirements:\n${message}`;
  }

  const errors = [];
  const invalidFields = [];

  if (['contact', 'demo'].includes(formType) && !providedMessage) {
    errors.push('A message is required.');
    invalidFields.push('message');
  }
  if (!firstName || firstName.length > 200) {
    errors.push('A valid first name is required.');
    invalidFields.push('first_name');
  }
  if (lastName.length > 200 || (['quote', 'demo'].includes(formType) && !lastName)) {
    errors.push('A valid last name is required.');
    invalidFields.push('last_name');
  }
  if (!email || !isValidEmail(email)) {
    errors.push('A valid email address is required.');
    invalidFields.push('email');
  }
  if (!isWebinar && (!phone || !/^[+]?[\d\s\-().]{7,20}$/.test(phone))) {
    errors.push('A valid phone number is required.');
    invalidFields.push('phone');
  }
  if (!isCareer && !isWebinar && (!company || company.length < 2)) {
    errors.push('Company name is required.');
    invalidFields.push('company');
  }
  if (isCareer) {
    const ext = file ? path.extname(file.originalname || '').toLowerCase() : '';
    if (!file || !file.buffer || file.size > 2097152 || !ALLOWED_RESUME_EXTS.has(ext)) {
      errors.push('Please attach a supported resume file smaller than 2 MB.');
      invalidFields.push('resume');
    }
  }

  return {
    errors,
    invalidFields: Array.from(new Set(invalidFields)),
    data: {
      formType,
      firstName,
      lastName,
      email,
      phone,
      company,
      message,
      isCareer,
      isWebinar,
      isQuoteRequest,
      recipientEmail: isCareer
        ? cfg.smtp.careersRecipientEmail
        : cfg.smtp.recipientEmail,
    },
  };
}

function createMailerRouter(express, cfg) {
  const router = express.Router();
  const upload = multer({
    storage: multer.memoryStorage(),
    limits: { fileSize: 2 * 1024 * 1024 },
  });

  const maybeUpload = (req, res, next) => {
    const ct = req.headers['content-type'] || '';
    if (ct.includes('multipart/form-data')) {
      return upload.single('resume')(req, res, (err) => {
        if (err) {
          return res.status(422).json({
            success: false,
            message: 'Please attach a supported resume file smaller than 2 MB.',
            fields: ['resume'],
          });
        }
        return next();
      });
    }
    return next();
  };

  router.post('/', maybeUpload, async (req, res) => {
    const body = req.body || {};
    const isAjax =
      String(req.headers['x-requested-with'] || '').toLowerCase() === 'xmlhttprequest' ||
      String(req.headers.accept || '').includes('application/json');

    // Honeypot anti-spam check
    if (body.website) {
      if (isAjax) {
        return res.json({ success: true, message: 'Thanks! Your message has been sent.' });
      }
      return res.redirect('/form-submission-success-page.html');
    }

    const { errors, invalidFields, data } = validateAndBuildSubmission(body, req.file, cfg);
    if (errors.length) {
      return res.status(422).json({
        success: false,
        message: cfg.previewMode ? 'Please complete all required fields.' : errors.join(' '),
        fields: invalidFields,
      });
    }

    if (cfg.previewMode) {
      res.setHeader('X-Sysarc-Preview', 'dry-run');
      return res.json({
        success: true,
        preview: true,
        message: 'Local preview: no email sent or lead stored.',
      });
    }

    // Production path: store in DB first, then send SMTP via Nodemailer
    let conn = null;
    let leadId = null;
    try {
      const dbRes = await getDatabaseConnection(cfg.db);
      conn = dbRes.conn;
      if (conn) {
        leadId = await saveLead(
          conn,
          cfg.db.tableLeads,
          {
            first_name: data.firstName,
            last_name: data.lastName,
            email: data.email,
            phone: data.phone,
            company: data.company,
            message: data.message,
          },
          {
            ip: req.ip || '',
            userAgent: req.headers['user-agent'] || '',
          }
        );
        if (leadId) {
          appendMailLog(cfg.rootDir, `DB SUCCESS | Lead ID=${leadId} stored for ${data.email}`);
        }
      } else if (dbRes.error) {
        appendMailLog(cfg.rootDir, `DB NOTICE | ${dbRes.error}`);
      }
    } catch (dbErr) {
      appendMailLog(cfg.rootDir, `DB ERROR | ${dbErr.message}`);
    }

    const fullName = `${data.firstName} ${data.lastName}`.trim();
    let subjectPrefix = data.isQuoteRequest ? 'New Quote Request' : 'New contact form message';
    if (data.isCareer) subjectPrefix = 'New job application';
    if (data.isWebinar) subjectPrefix = 'New webinar registration';

    const subject = `${subjectPrefix} from ${fullName} (${data.company}) - Sysarc Infomatix`;
    let textBody = data.isQuoteRequest
      ? 'You received a new GET QUOTE request from your website.\n\n'
      : 'You received a new message from your website contact form.\n\n';
    textBody += `Name:       ${fullName}\nEmail:      ${data.email}\nPhone:      ${data.phone}\nCompany:    ${data.company}\nDate:       ${new Date().toISOString()}\n`;
    if (leadId) textBody += `Lead ID:    #${leadId} (Saved in Database)\n`;
    textBody += `\nMessage:\n${data.message}\n`;

    const transporter = nodemailer.createTransport({
      host: cfg.smtp.host,
      port: cfg.smtp.port,
      secure: cfg.smtp.port === 465,
      auth: {
        user: cfg.smtp.user,
        pass: cfg.smtp.pass,
      },
      connectionTimeout: 15000,
    });

    try {
      const mailOpts = {
        from: `"Sysarc Infomatix" <${cfg.smtp.user}>`,
        to: data.recipientEmail,
        replyTo: `"${fullName}" <${data.email}>`,
        subject,
        text: textBody,
      };
      if (data.isCareer && req.file) {
        mailOpts.attachments = [
          {
            filename: path.basename(req.file.originalname || 'resume'),
            content: req.file.buffer,
          },
        ];
      }
      await transporter.sendMail(mailOpts);
      if (conn && leadId) {
        await updateLeadMailStatus(conn, cfg.db.tableLeads, leadId, 'sent');
      }
      appendMailLog(cfg.rootDir, `SMTP SUCCESS | To=${data.recipientEmail} | Sender=${data.email}`);

      // Best-effort confirmation email to submitter
      try {
        await transporter.sendMail({
          from: `"Sysarc Infomatix" <${cfg.smtp.user}>`,
          to: `"${fullName}" <${data.email}>`,
          subject: 'Thank you for contacting Sysarc Infomatix',
          text:
            `Dear ${data.firstName},\n\nThank you for reaching out to Sysarc Infomatix.\n\n` +
            `We have received your submission with the following details:\n` +
            `Company: ${data.company}\nPhone: ${data.phone}\n\n` +
            `Our team will review your inquiry and get in touch with you shortly.\n\n` +
            `Best regards,\nSysarc Infomatix Team\nhttps://sysarcinfomatix.com\n`,
        });
      } catch (ackErr) {
        appendMailLog(cfg.rootDir, `SMTP ACK NOTICE | ${ackErr.message}`);
      }

      if (conn) await conn.end().catch(() => {});
      if (isAjax) {
        return res.json({
          success: true,
          message: `Thanks ${data.firstName}! Your message has been sent successfully.`,
        });
      }
      return res.redirect('/form-submission-success-page.html');
    } catch (mailErr) {
      if (conn && leadId) {
        await updateLeadMailStatus(conn, cfg.db.tableLeads, leadId, 'failed', mailErr.message).catch(() => {});
      }
      if (conn) await conn.end().catch(() => {});
      appendMailLog(cfg.rootDir, `SMTP ERROR | ${mailErr.message}`);

      if (leadId) {
        if (isAjax) {
          return res.json({
            success: true,
            message: `Thanks ${data.firstName}! Your message has been received. Our team will reach out to you shortly.`,
          });
        }
        return res.redirect('/form-submission-success-page.html');
      }

      return res.status(isAjax ? 500 : 503).json({
        success: false,
        message: 'Sorry, the message could not be sent. Please try again later.',
      });
    }
  });

  router.all('/', (_req, res) => {
    res.status(405).json({ success: false, message: 'Method not allowed.' });
  });

  return router;
}

module.exports = {
  validateAndBuildSubmission,
  createMailerRouter,
};
