import type { Config } from 'eslint/config'
import { plugin } from './plugin/index.js'
import type { FetchInEffectOptions } from './plugin/rules/no-fetch-in-effect.js'
import type { HardcodedTextOptions } from './plugin/rules/no-hardcoded-text.js'
import type { PaletteOptions } from './plugin/rules/no-tailwind-palette.js'

export interface CoreRuleOptions {
  noTailwindPalette?: PaletteOptions
  noHardcodedText?: HardcodedTextOptions
  noFetchInEffect?: FetchInEffectOptions
}

export interface CoreOptions {
  rules?: CoreRuleOptions
}

export const llfunnelCore = (options: CoreOptions = {}): Config[] => {
  const rules = options.rules ?? {}

  return [
    {
      plugins: { llfunnel: plugin },
      rules: {
        'llfunnel/no-tailwind-palette': ['error', rules.noTailwindPalette ?? {}],
        'llfunnel/no-dark-variant': 'error',
        'llfunnel/no-rgba-or-important': 'error',
        'llfunnel/no-hardcoded-text': ['error', rules.noHardcodedText ?? {}],
        'llfunnel/no-fetch-in-effect': ['error', rules.noFetchInEffect ?? {}],
      },
    },
  ]
}
