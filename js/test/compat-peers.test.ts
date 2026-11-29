import { readFileSync } from 'node:fs'
import { describe, expect, it } from 'vitest'

const manifest = JSON.parse(readFileSync(new URL('../package.json', import.meta.url), 'utf8')) as {
  peerDependencies: Record<string, string>
  peerDependenciesMeta: Record<string, { optional?: boolean }>
}

describe('compatibility window', () => {
  it('claims ESLint 10 only', () => {
    expect(manifest.peerDependencies.eslint).toBe('^10.0.0')
  })

  it('claims the TypeScript range typescript-eslint supports', () => {
    expect(manifest.peerDependencies.typescript).toBe('>=5.8.0 <6.1.0')
  })

  it('claims stylelint 18 and keeps it optional', () => {
    expect(manifest.peerDependencies.stylelint).toBe('^18.0.0')
    expect(manifest.peerDependenciesMeta.stylelint?.optional).toBe(true)
  })
})
