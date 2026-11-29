import { RuleTester } from '@typescript-eslint/rule-tester'
import { afterAll, describe, it } from 'vitest'
import { noDarkVariant } from '../../src/plugin/rules/no-dark-variant.js'
import { noRgbaOrImportant } from '../../src/plugin/rules/no-rgba-or-important.js'
import { noTailwindPalette } from '../../src/plugin/rules/no-tailwind-palette.js'

RuleTester.afterAll = afterAll
RuleTester.describe = describe
RuleTester.it = it

const ruleTester = new RuleTester({
  languageOptions: { parserOptions: { ecmaFeatures: { jsx: true } } },
})

describe('llfunnel plugin', () => {
  ruleTester.run('no-dark-variant', noDarkVariant, {
    valid: [{ code: '<div className="bg-background text-foreground" />' }, { code: 'const label = "dark"' }],
    invalid: [
      {
        code: '<div className="bg-white dark:bg-black" />',
        errors: [{ messageId: 'darkVariant', data: { token: 'dark:bg-black' } }],
      },
    ],
  })

  ruleTester.run('no-rgba-or-important', noRgbaOrImportant, {
    valid: [{ code: '<div className="bg-background" />' }, { code: 'const color = `rgb(0 0 0 / 50%)`' }],
    invalid: [
      {
        code: '<div className="bg-background !p-0" />',
        errors: [{ messageId: 'important' }],
      },
      {
        code: '<div style={{ color: "rgba(0, 0, 0, 0.5)" }} />',
        errors: [{ messageId: 'rgba' }],
      },
    ],
  })

  ruleTester.run('no-tailwind-palette', noTailwindPalette, {
    valid: [{ code: '<div className="bg-background text-foreground border-border" />' }],
    invalid: [
      {
        code: '<div className="bg-white text-gray-600" />',
        errors: [{ messageId: 'palette' }, { messageId: 'palette' }],
      },
      {
        code: 'cn("p-2", "text-slate-400")',
        errors: [{ messageId: 'palette' }],
      },
    ],
  })
})
