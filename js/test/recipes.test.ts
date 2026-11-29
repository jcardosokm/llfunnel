import { readFileSync } from 'node:fs'
import { describe, expect, it } from 'vitest'
import { rules } from '../src/plugin/index.js'

const recipes = readFileSync(new URL('../../recipes/eslint.md', import.meta.url), 'utf8')

describe('recipes', () => {
  it('has a section for every plugin rule', () => {
    const ids = Object.keys(rules).map((name) => `llfunnel/${name}`)
    expect(ids.length).toBeGreaterThan(0)

    for (const id of ids) {
      expect(recipes).toContain(`## ${id}`)
    }
  })

  it('covers the preset rules that the opt-in entries configure', () => {
    for (const id of ['no-alert', 'no-restricted-imports', 'no-restricted-syntax']) {
      expect(recipes).toContain(`## ${id}`)
    }
  })
})
