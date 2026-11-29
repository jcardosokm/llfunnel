import { Linter } from 'eslint'
import type { Config } from 'eslint/config'
import tseslint from 'typescript-eslint'

const typescriptParser: Config = {
  files: ['**/*.{ts,tsx}'],
  languageOptions: {
    parser: tseslint.parser,
    parserOptions: {
      ecmaFeatures: { jsx: true },
    },
  },
}

export const lint = (config: Config[], code: string, filename: string) =>
  new Linter().verify(code, [typescriptParser, ...config], { filename })
