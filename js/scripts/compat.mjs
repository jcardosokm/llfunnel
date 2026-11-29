import { execFileSync } from 'node:child_process'
import { mkdirSync, mkdtempSync, readFileSync, rmSync, writeFileSync } from 'node:fs'
import { tmpdir } from 'node:os'
import { join, resolve } from 'node:path'

const args = process.argv.slice(2)
const option = (name) => {
  const index = args.indexOf(name)
  return index === -1 ? undefined : args[index + 1]
}

const eslintVersion = option('--eslint')
const typescriptVersion = option('--typescript')
const tarball = option('--tarball')
const withStylelint = args.includes('--no-stylelint') === false

if (eslintVersion === undefined || typescriptVersion === undefined || tarball === undefined) {
  console.error('usage: node scripts/compat.mjs --eslint <version> --typescript <version> --tarball <path> [--no-stylelint]')
  process.exit(1)
}

const run = (command, commandArgs, cwd) =>
  execFileSync(command, commandArgs, { cwd, encoding: 'utf8', stdio: ['ignore', 'pipe', 'pipe'] })

const consumer = mkdtempSync(join(tmpdir(), 'llfunnel-compat-'))

const main = () => {
  writeFileSync(join(consumer, 'package.json'), JSON.stringify({ name: 'llfunnel-compat', private: true, type: 'module' }, null, 2))
  writeFileSync(join(consumer, '.npmrc'), '@jcardosokm:registry=https://npm.pkg.github.com\n')

  const dependencies = [resolve(tarball), `eslint@${eslintVersion}`, `typescript@${typescriptVersion}`]
  if (withStylelint) dependencies.push('stylelint@18', 'stylelint-config-standard@41')
  run('npm', ['install', '--no-audit', '--no-fund', ...dependencies], consumer)

  writeFileSync(
    join(consumer, 'tsconfig.json'),
    JSON.stringify({ compilerOptions: { jsx: 'react-jsx', strict: true, noEmit: true, skipLibCheck: true }, include: ['src'] }, null, 2),
  )
  writeFileSync(join(consumer, 'app.css'), '@import "tailwindcss";\n')
  writeFileSync(
    join(consumer, 'eslint.config.js'),
    `import { llfunnelCore, llfunnelPreset, sharedStylelintConfig } from '@jcardosokm/llfunnel'

export default [
  ...llfunnelPreset({
    files: ['src/**/*.tsx'],
    tsFiles: ['src/**/*.tsx'],
    tailwindCss: 'app.css',
    tsconfigRootDir: import.meta.dirname,
  }),
  ...llfunnelCore(),
]

export const stylelint = sharedStylelintConfig()
`,
  )
  mkdirSync(join(consumer, 'src'), { recursive: true })
  writeFileSync(
    join(consumer, 'src/Sample.tsx'),
    `import { useEffect, useState } from 'react'

export const Sample = () => {
  const [value, setValue] = useState('')
  useEffect(() => {
    fetch('/api/value')
  }, [])

  return (
    <div className="bg-white dark:bg-black">
      <input placeholder="Search" value={value} onChange={(event) => setValue(event.target.value)} />
      <button>{'Save'}</button>
    </div>
  )
}
`,
  )

  const lintConfig = readFileSync(join(consumer, 'eslint.config.js'), 'utf8')
  if (lintConfig.includes('sharedStylelintConfig') === false) throw new Error('eslint config lost the stylelint import')

  let lintOutput = ''
  let lintExit = 0
  try {
    lintOutput = run('npx', ['eslint', 'src', '--max-warnings', '0'], consumer)
  } catch (error) {
    lintExit = error.status ?? 1
    lintOutput = `${error.stdout ?? ''}${error.stderr ?? ''}`
  }

  const expected = ['llfunnel/no-tailwind-palette', 'llfunnel/no-hardcoded-text', 'llfunnel/no-fetch-in-effect']
  for (const rule of expected) {
    if (lintOutput.includes(rule) === false) {
      throw new Error(`eslint did not report ${rule} on eslint ${eslintVersion} / typescript ${typescriptVersion}:\n${lintOutput}`)
    }
  }
  if (lintExit !== 1) throw new Error(`eslint exited ${lintExit}, expected 1 (failures found):\n${lintOutput}`)

  const listed = run('npx', ['llfunnel', 'list'], consumer)
  if (listed.includes('no-emojis') === false) throw new Error(`llfunnel list is missing no-emojis:\n${listed}`)

  const stylelintConfig = run(
    'node',
    ['--input-type=module', '-e', "const m = await import('@jcardosokm/llfunnel/stylelint'); if (typeof m.sharedStylelintConfig !== 'function') process.exit(1)"],
    consumer,
  )
  if (stylelintConfig !== '') throw new Error(`unexpected output importing the stylelint config: ${stylelintConfig}`)

  console.log(`ok: eslint ${eslintVersion}, typescript ${typescriptVersion}${withStylelint ? '' : ', without stylelint'}`)
}

try {
  main()
} finally {
  rmSync(consumer, { recursive: true, force: true })
}
