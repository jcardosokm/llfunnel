import { resolve } from 'node:path'
import { formatViolation } from './check.js'
import { checks, findCheck } from './checks/index.js'

const USAGE = `Usage: llfunnel check <name> [options]

Runs one rule over the current repository and prints one line per failure.

Checks:
${checks.map((check) => `  ${check.name.padEnd(16)} ${check.summary}`).join('\n')}

Options:
  --root <dir>        Repository root (default: current directory)
  --include <path>    Only this path; repeatable (default: everything)
  --exclude <path>    Skip this path; repeatable`

export const run = async (argv: string[], cwd = process.cwd()): Promise<number> => {
  const [command, name] = argv

  if (command === undefined || command === '--help' || command === '-h' || command === 'help') {
    console.log(USAGE)
    return command === undefined ? 1 : 0
  }

  if (command === 'list') {
    for (const check of checks) console.log(check.name)
    return 0
  }

  if (command !== 'check' || name === undefined) {
    console.error(USAGE)
    return 1
  }

  const check = findCheck(name)
  if (check === undefined) {
    console.error(`llfunnel: unknown check "${name}". Run llfunnel list to see the checks.`)
    return 1
  }

  const args = argv.slice(2)
  const rootIndex = args.indexOf('--root')
  const root = rootIndex === -1 ? cwd : resolve(cwd, args[rootIndex + 1] ?? cwd)

  const violations = await check.run({ root, args })
  for (const violation of violations) console.error(formatViolation(check.name, violation))

  if (violations.length > 0) {
    console.error(`${violations.length} ${violations.length === 1 ? 'failure' : 'failures'} in llfunnel/${check.name}.`)
    return 1
  }

  console.log(`${check.name}: no findings.`)
  return 0
}
