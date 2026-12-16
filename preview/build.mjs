import { chmodSync, cpSync, existsSync, mkdirSync, rmSync, copyFileSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { spawnSync } from 'node:child_process';

const projectRoot = dirname(dirname(fileURLToPath(import.meta.url)));
const dist = join(projectRoot, 'dist');
const appDestination = join(dist, 'app');
const phpDestination = join(dist, 'php');

rmSync(dist, { recursive: true, force: true });
mkdirSync(appDestination, { recursive: true });

// В dynamic-предпросмотр попадает настоящее Laravel-приложение, а не статическая имитация.
const entries = [
    'app',
    'config',
    'database',
    'lang',
    'public',
    'resources',
    'routes',
    'storage',
    'artisan',
    'composer.json',
    'composer.lock',
];

for (const entry of entries) {
    cpSync(join(projectRoot, entry), join(appDestination, entry), {
        recursive: true,
        filter: (source) => !source.includes(`${join('database', 'database.sqlite')}`)
            && !source.includes(`${join('storage', 'logs', 'laravel.log')}`),
    });
}

if (existsSync(join(projectRoot, 'vendor', 'autoload.php'))) {
    cpSync(join(projectRoot, 'vendor'), join(appDestination, 'vendor'), { recursive: true });
}

// У dynamic-платформы корневое имя bootstrap зарезервировано, поэтому копия каталога
// начальной загрузки Laravel хранится отдельно и возвращается на своё место внутри dist/app.
cpSync(
    join(projectRoot, 'preview', 'laravel-bootstrap'),
    join(appDestination, 'bootstrap'),
    { recursive: true },
);

// Локальные кэши пакетов и шаблонов не переносим: production-autoload собирается без dev-пакетов.
for (const cacheDirectory of [
    join(appDestination, 'bootstrap', 'cache'),
    join(appDestination, 'storage', 'framework', 'views'),
]) {
    rmSync(cacheDirectory, { recursive: true, force: true });
    mkdirSync(cacheDirectory, { recursive: true });
}

cpSync(join(projectRoot, 'preview', 'php'), phpDestination, { recursive: true });

// Если vendor не перенесён, устанавливаем зафиксированные production-зависимости прямо в dist/app.
if (!existsSync(join(appDestination, 'vendor', 'autoload.php'))) {
    const phpBinary = join(phpDestination, 'bin', 'php');
    const extensionDirectory = join(phpDestination, 'extensions');
    const phpConfiguration = join(phpDestination, 'build.ini');
    chmodSync(phpBinary, 0o755);
    writeFileSync(phpConfiguration, [
        `extension_dir=${extensionDirectory}`,
        ...['ctype', 'curl', 'dom', 'fileinfo', 'iconv', 'mbstring', 'mysqlnd', 'pdo',
            'pdo_mysql', 'pdo_sqlite', 'phar', 'simplexml', 'sqlite3', 'tokenizer',
            'xml', 'xmlreader', 'xmlwriter'].map((extension) => `extension=${extension}`),
        'memory_limit=512M',
        '',
    ].join('\n'));

    const result = spawnSync(phpBinary, [
        join(projectRoot, 'preview', 'composer.phar'),
        'install',
        '--no-dev',
        '--no-scripts',
        '--no-interaction',
        '--prefer-dist',
        '--no-progress',
        '--optimize-autoloader',
    ], {
        cwd: appDestination,
        env: {
            ...process.env,
            PHPRC: phpConfiguration,
            LD_LIBRARY_PATH: [join(phpDestination, 'lib'), process.env.LD_LIBRARY_PATH].filter(Boolean).join(':'),
        },
        stdio: 'inherit',
    });

    if (result.error || result.status !== 0) {
        throw result.error || new Error(`Composer install завершился с кодом ${result.status}.`);
    }
}

copyFileSync(join(projectRoot, 'preview', 'boot.mjs'), join(dist, 'boot.js'));
console.log('Laravel 10 / PHP 8.1 preview bundle: dist/boot.js');
