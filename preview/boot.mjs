import { chmodSync, closeSync, existsSync, mkdirSync, openSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { randomBytes } from 'node:crypto';
import { spawn, spawnSync } from 'node:child_process';

const bundleRoot = dirname(fileURLToPath(import.meta.url));
const appRoot = join(bundleRoot, 'app');
const phpBinary = join(bundleRoot, 'php', 'bin', 'php');
const extensionDirectory = join(bundleRoot, 'php', 'extensions');
const libraryDirectory = join(bundleRoot, 'php', 'lib');
const databasePath = join(appRoot, 'database', 'database.sqlite');
const markerPath = join(appRoot, 'storage', 'app', 'preview-initialized');
const environmentPath = join(appRoot, '.env');
const phpConfigurationPath = join(appRoot, 'storage', 'app', 'preview-php.ini');
const port = Number(process.env.PORT || 3000);

for (const directory of [
    join(appRoot, 'storage', 'app'),
    join(appRoot, 'storage', 'framework', 'cache', 'data'),
    join(appRoot, 'storage', 'framework', 'sessions'),
    join(appRoot, 'storage', 'framework', 'views'),
    join(appRoot, 'storage', 'logs'),
    join(appRoot, 'bootstrap', 'cache'),
]) {
    mkdirSync(directory, { recursive: true });
}

if (!existsSync(databasePath)) {
    closeSync(openSync(databasePath, 'a'));
}

if (!existsSync(environmentPath)) {
    const appKey = process.env.APP_KEY || `base64:${randomBytes(32).toString('base64')}`;
    writeFileSync(environmentPath, [
        'APP_NAME="Eclipse Game"',
        'APP_ENV=production',
        `APP_KEY=${appKey}`,
        'APP_DEBUG=false',
        `APP_URL=http://localhost:${port}`,
        'APP_LOCALE=ru',
        'APP_FALLBACK_LOCALE=ru',
        'LOG_CHANNEL=stderr',
        'LOG_LEVEL=info',
        'DB_CONNECTION=sqlite',
        `DB_DATABASE=${databasePath}`,
        'SESSION_DRIVER=database',
        'SESSION_LIFETIME=120',
        'SESSION_ENCRYPT=false',
        'QUEUE_CONNECTION=database',
        'CACHE_DRIVER=database',
        'MAIL_MAILER=log',
        '',
    ].join('\n'));
}

const extensions = [
    'ctype', 'curl', 'dom', 'fileinfo', 'iconv', 'mbstring', 'mysqlnd',
    'pdo', 'pdo_mysql', 'pdo_sqlite', 'phar', 'simplexml', 'sqlite3',
    'tokenizer', 'xml', 'xmlreader', 'xmlwriter',
];
writeFileSync(phpConfigurationPath, [
    `extension_dir=${extensionDirectory}`,
    ...extensions.map((extension) => `extension=${extension}`),
    'memory_limit=512M',
    'date.timezone=UTC',
    '',
].join('\n'));

chmodSync(phpBinary, 0o755);

const phpEnvironment = {
    ...process.env,
    PHPRC: phpConfigurationPath,
    LD_LIBRARY_PATH: [libraryDirectory, process.env.LD_LIBRARY_PATH].filter(Boolean).join(':'),
};

function runArtisan(args) {
    const result = spawnSync(phpBinary, ['artisan', ...args], {
        cwd: appRoot,
        env: phpEnvironment,
        stdio: 'inherit',
    });

    if (result.error || result.status !== 0) {
        throw result.error || new Error(`Artisan ${args.join(' ')} завершился с кодом ${result.status}.`);
    }
}

try {
    runArtisan(existsSync(markerPath)
        ? ['migrate', '--force']
        : ['migrate', '--seed', '--force']);
    writeFileSync(markerPath, new Date().toISOString());
} catch (error) {
    console.error('Не удалось подготовить базу данных Eclipse Game:', error);
    process.exit(1);
}

console.log(`Eclipse Game (Laravel) запускается на порту ${port}`);
const server = spawn(phpBinary, [
    '-c',
    phpConfigurationPath,
    '-S',
    `0.0.0.0:${port}`,
    '-t',
    join(appRoot, 'public'),
    join(appRoot, 'vendor', 'laravel', 'framework', 'src', 'Illuminate', 'Foundation', 'resources', 'server.php'),
], {
    cwd: join(appRoot, 'public'),
    env: phpEnvironment,
    stdio: 'inherit',
});

for (const signal of ['SIGTERM', 'SIGINT']) {
    process.on(signal, () => server.kill(signal));
}

server.on('error', (error) => {
    console.error('Ошибка запуска PHP-сервера:', error);
    process.exit(1);
});

server.on('exit', (code, signal) => {
    if (signal) {
        process.kill(process.pid, signal);
    } else {
        process.exit(code ?? 1);
    }
});
