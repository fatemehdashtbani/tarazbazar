import express from 'express';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const app = express();
const PORT = Number(process.env.PORT) || 3000;
const HOST = '0.0.0.0';

app.set('view engine', 'ejs');
app.set('views', path.join(__dirname, 'views'));

app.use(express.json());
app.use(express.urlencoded({ extended: true }));
app.use(express.static(path.join(__dirname, 'public')));

app.get('/up', (_req, res) => {
    res.status(200).json({ status: 'ok' });
});

app.get('/', (_req, res) => {
    res.render('welcome', {
        appName: process.env.APP_NAME || 'Laravel',
        locale: (process.env.APP_LOCALE || 'en').replace('_', '-'),
        version: '13.x',
        hasLogin: false,
        user: null,
    });
});

app.listen(PORT, HOST, () => {
    console.log(`Server listening on http://${HOST}:${PORT}`);
});
