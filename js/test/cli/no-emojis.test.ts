import { mkdtempSync, mkdirSync, writeFileSync } from 'node:fs'
import { execFileSync } from 'node:child_process'
import { tmpdir } from 'node:os'
import { join } from 'node:path'
import { describe, expect, it } from 'vitest'
import { findEmojiViolations, isScoped } from '../../src/cli/checks/no-emojis.js'
import { formatViolation } from '../../src/cli/check.js'
import { run } from '../../src/cli/run.js'

const repo = (files: Record<string, string>): string => {
  const root = mkdtempSync(join(tmpdir(), 'llfunnel-'))
  execFileSync('git', ['init', '-q'], { cwd: root })
  for (const [path, content] of Object.entries(files)) {
    const full = join(root, path)
    mkdirSync(join(full, '..'), { recursive: true })
    writeFileSync(full, content)
  }
  execFileSync('git', ['add', '-A'], { cwd: root })
  return root
}

describe('no-emojis', () => {
  it('reports one violation per file with an emoji', () => {
    const root = repo({
      'src/ok.ts': 'const label = "OK"\n',
      'src/bad.ts': 'const label = "🚀 ship"\n',
      'docs/bad.md': 'done ✅\n',
    })

    expect(findEmojiViolations(root, ['.'], [])).toEqual([
      { file: 'docs/bad.md', line: 1 },
      { file: 'src/bad.ts', line: 1 },
    ])
  })

  it('honours include and exclude paths', () => {
    const root = repo({ 'src/bad.ts': '🚀\n', 'vendor/bad.ts': '🚀\n' })

    expect(findEmojiViolations(root, ['src'], ['vendor'])).toEqual([{ file: 'src/bad.ts', line: 1 }])
    expect(isScoped('src/a.ts', ['src'], [])).toBe(true)
    expect(isScoped('src2/a.ts', ['src'], [])).toBe(false)
  })

  it('prints one line per failure with the rule and the fix', () => {
    expect(formatViolation('no-emojis', { file: 'src/bad.ts', line: 3, message: 'contains an emoji; remove it.' })).toBe(
      'llfunnel/no-emojis: src/bad.ts:3 contains an emoji; remove it.',
    )
  })

  it('exits 1 on a failure and 0 on a clean tree', async () => {
    const bad = repo({ 'src/bad.ts': '🚀\n' })
    const good = repo({ 'src/good.ts': 'ok\n' })

    expect(await run(['check', 'no-emojis', '--root', bad])).toBe(1)
    expect(await run(['check', 'no-emojis', '--root', good])).toBe(0)
  })
})
