import { spawn } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';
import { resolve } from 'node:path';

/**
 * Resolve PORT from process.env first, then .env file, defaulting to 3000.
 */
function resolvePort() {
  if (process.env.PORT && /^\d+$/.test(process.env.PORT.trim())) {
    return process.env.PORT.trim();
  }

  const envPath = resolve(process.cwd(), '.env');
  if (existsSync(envPath)) {
    const content = readFileSync(envPath, 'utf8');
    const match = content.match(/^PORT\s*=\s*["']?(\d+)["']?/m);
    if (match?.[1]) {
      return match[1];
    }
  }

  return '3000';
}

const port = resolvePort();
const host = process.env.HOST || '0.0.0.0';

const child = spawn('php', ['artisan', 'serve', `--host=${host}`, `--port=${port}`], {
  stdio: 'inherit',
  env: {
    ...process.env,
    PORT: port,
  },
});

child.on('error', (error) => {
  console.error(`Failed to start Laravel server: ${error.message}`);
  process.exit(1);
});

child.on('exit', (code) => {
  process.exit(code ?? 0);
});
