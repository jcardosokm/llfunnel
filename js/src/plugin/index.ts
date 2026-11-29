import type { ESLint } from 'eslint'
import { noDarkVariant } from './rules/no-dark-variant.js'
import { noRgbaOrImportant } from './rules/no-rgba-or-important.js'
import { noTailwindPalette } from './rules/no-tailwind-palette.js'

const ruleSet = {
  'no-dark-variant': noDarkVariant,
  'no-rgba-or-important': noRgbaOrImportant,
  'no-tailwind-palette': noTailwindPalette,
}

export const rules = ruleSet

export const plugin = {
  meta: { name: '@jcardosokm/llfunnel', version: '0.0.0' },
  rules: ruleSet as unknown as ESLint.Plugin['rules'],
} satisfies ESLint.Plugin

export default plugin
