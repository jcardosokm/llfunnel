import { readFileSync } from 'node:fs'
import { join } from 'node:path'
import type { Check } from '../check.js'
import { listTrackedFiles } from '../git-files.js'

const DEFAULT_INCLUDE = ['.']
const DEFAULT_EXCLUDE: string[] = []

const EMOJI_PATTERN = /[\p{Extended_Pictographic}\u{FE0F}\u{2700}-\u{27BF}]/u

const matches = (path: string, pattern: string): boolean =>
  pattern === '.' || path === pattern || path.startsWith(`${pattern.replace(/\/$/, '')}/`)

export const isScoped = (path: string, include: string[], exclude: string[]): boolean =>
  include.some((pattern) => matches(path, pattern)) && exclude.some((pattern) => matches(path, pattern)) === false

const readText = (fullPath: string): string | null => {
  try {
    const buffer = readFileSync(fullPath)
    if (buffer.includes(0)) return null
    return new TextDecoder('utf-8', { fatal: true }).decode(buffer)
  } catch {
    return null
  }
}

export const findEmojiViolations = (root: string, include: string[], exclude: string[]): Array<{ file: string; line: number }> => {
  const violations: Array<{ file: string; line: number }> = []

  for (const file of listTrackedFiles(root)) {
    if (isScoped(file, include, exclude) === false) continue
    const text = readText(join(root, file))
    if (text === null) continue
    const lines = text.split(/\r?\n/)
    const index = lines.findIndex((line) => EMOJI_PATTERN.test(line))
    if (index === -1) continue
    violations.push({ file, line: index + 1 })
  }

  return violations
}

const parsePattern = (args: string[], flag: string): string[] => {
  const values: string[] = []
  for (let index = 0; index < args.length; index += 1) {
    const value = args[index + 1]
    if (args[index] === flag && value !== undefined) {
      values.push(value)
      index += 1
    }
  }
  return values
}

export const noEmojis: Check = {
  name: 'no-emojis',
  summary: 'No emoji characters in product code, docs or scripts.',
  run: ({ root, args }) => {
    const include = parsePattern(args, '--include')
    const exclude = parsePattern(args, '--exclude')
    return findEmojiViolations(root, include.length > 0 ? include : DEFAULT_INCLUDE, exclude.length > 0 ? exclude : DEFAULT_EXCLUDE).map(
      ({ file, line }) => ({ file, line, message: 'contains an emoji; remove it (or replace it with a short ASCII word).' }),
    )
  },
}
