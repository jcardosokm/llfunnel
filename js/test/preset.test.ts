import { describe, expect, it } from 'vitest'
import { llfunnelPreset, reactHooksAuthoritative } from '../src/preset.js'

const preset = llfunnelPreset({
  files: ['src/**/*.{ts,tsx}'],
  tailwindCss: 'src/index.css',
  tsconfigRootDir: '/repo',
})

const rulesFor = (fragment: string): Record<string, unknown> => {
  const merged: Record<string, unknown> = {}
  for (const config of preset) {
    const files = (config as { files?: unknown }).files
    if (files !== undefined && Array.isArray(files) && files.some((pattern) => String(pattern).includes(fragment)) === false) continue
    const rules = (config as { rules?: Record<string, unknown> }).rules
    if (rules !== undefined) Object.assign(merged, rules)
  }
  return merged
}

describe('llfunnelPreset', () => {
  it('turns every @eslint-react rule to error, including the React 19 and key checks', () => {
    const rules = rulesFor('src/**')
    for (const rule of ['no-array-index-key', 'no-forward-ref', 'no-context-provider', 'no-use-context']) {
      expect(rules[`@eslint-react/${rule}`]).toBe('error')
    }
  })

  it('keeps react-hooks authoritative for the compiler rules', () => {
    const rules = rulesFor('src/**')
    for (const rule of reactHooksAuthoritative) {
      expect(rules[`@eslint-react/${rule}`]).toBe('off')
    }
    expect(rules['react-hooks/rules-of-hooks']).toBe('error')
  })

  it('turns the you-might-not-need-an-effect rules to error', () => {
    const rules = rulesFor('src/**')
    const effectRules = Object.entries(rules).filter(([rule]) => rule.startsWith('react-you-might-not-need-an-effect/'))
    expect(effectRules.length).toBeGreaterThan(0)
    for (const [, level] of effectRules) expect(level).toBe('error')
  })

  it('requires a description on eslint-disable comments', () => {
    expect(rulesFor('src/**')['@eslint-community/eslint-comments/require-description']).toBe('error')
  })

  it('bans dangerouslySetInnerHTML', () => {
    const restricted = preset.flatMap((config) => {
      const entry = (config as { rules?: Record<string, unknown> }).rules?.['no-restricted-syntax']
      return Array.isArray(entry) ? (entry.slice(1) as Array<{ selector: string }>) : []
    })
    expect(restricted.some((entry) => entry.selector.includes('dangerouslySetInnerHTML'))).toBe(true)
  })

  it('keeps react-refresh at the level the project asks for', () => {
    const warn = llfunnelPreset({ tailwindCss: 'x.css', tsconfigRootDir: '/repo', reactRefresh: 'warn' })
    const rules: Record<string, unknown> = {}
    for (const config of warn) Object.assign(rules, (config as { rules?: Record<string, unknown> }).rules ?? {})
    expect(rules['react-refresh/only-export-components']).toEqual(['warn', { allowConstantExport: true }])
    expect(rulesFor('src/**')['react-refresh/only-export-components']).toEqual(['error', { allowConstantExport: true }])
  })

  it('passes the floating promise safe calls through', () => {
    const custom = llfunnelPreset({
      tailwindCss: 'x.css',
      tsconfigRootDir: '/repo',
      floatingPromiseSafeCalls: [{ package: 'react-router', name: 'NavigateFunction' }],
    })
    const rules: Record<string, unknown> = {}
    for (const config of custom) Object.assign(rules, (config as { rules?: Record<string, unknown> }).rules ?? {})
    expect(rules['@typescript-eslint/no-floating-promises']).toEqual([
      'error',
      { allowForKnownSafeCalls: [{ from: 'package', package: 'react-router', name: 'NavigateFunction' }] },
    ])
  })

  it('ends with prettier', () => {
    const rules = (preset[preset.length - 1] as { rules?: Record<string, unknown> }).rules ?? {}
    expect(rules['no-unexpected-multiline']).toBe(0)
    expect(rules.curly).toBe(0)
  })
})
