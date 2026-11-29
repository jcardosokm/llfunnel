import js from '@eslint/js'
import eslintReact from '@eslint-react/eslint-plugin'
import eslintComments from '@eslint-community/eslint-plugin-eslint-comments'
import prettier from 'eslint-config-prettier'
import reactHooks from 'eslint-plugin-react-hooks'
import reactRefresh from 'eslint-plugin-react-refresh'
import reactYouMightNotNeedAnEffect from 'eslint-plugin-react-you-might-not-need-an-effect'
import tailwind from 'eslint-plugin-tailwindcss'
import { globalIgnores } from 'eslint/config'
import type { Config } from 'eslint/config'
import globals from 'globals'
import { join } from 'node:path'
import tseslint from 'typescript-eslint'
import { plugin } from './plugin/index.js'

export interface PresetOptions {
  files?: string[]
  tailwindCss: string
  tsconfigRootDir: string
  ignores?: string[]
  reactRefresh?: 'error' | 'warn' | 'off'
  floatingPromiseSafeCalls?: Array<{ package: string; name: string }>
  tsFiles?: string[]
}

const rulesOf = (config: unknown): Record<string, unknown> | undefined =>
  config !== null && typeof config === 'object' && 'rules' in config
    ? (config as { rules?: Record<string, unknown> }).rules
    : undefined

const atError = (rules: Record<string, unknown> | undefined): Record<string, unknown> =>
  Object.fromEntries(Object.keys(rules ?? {}).map((rule) => [rule, 'error']))

export const reactHooksAuthoritative = [
  'error-boundaries',
  'exhaustive-deps',
  'globals',
  'immutability',
  'purity',
  'refs',
  'rules-of-hooks',
  'set-state-in-render',
  'static-components',
  'unsupported-syntax',
  'use-memo',
]

const reactHooksAuthoritativeRules = Object.fromEntries(
  reactHooksAuthoritative.map((rule) => [`@eslint-react/${rule}`, 'off']),
)

export const baseRestrictedSyntax = [
  {
    selector: "JSXAttribute[name.name='dangerouslySetInnerHTML']",
    message: 'Do not use dangerouslySetInnerHTML to prevent XSS vulnerabilities.',
  },
]

export const llfunnelPreset = (options: PresetOptions): Config[] => {
  const files = options.files ?? ['**/*.{js,jsx,ts,tsx}']
  const tsFiles = options.tsFiles ?? files
  const ignores = options.ignores ?? []
  const reactRefreshLevel = options.reactRefresh ?? 'error'

  const safeCalls = (options.floatingPromiseSafeCalls ?? []).map((call) => ({ from: 'package' as const, ...call }))

  const config = [
    globalIgnores([
      'dist',
      'node_modules',
      '**/vendor',
      '**/*.generated.ts',
      ...ignores,
    ]),
    {
      files,
      languageOptions: {
        ecmaVersion: 2020,
        globals: globals.browser,
        parserOptions: {
          ecmaVersion: 'latest',
          ecmaFeatures: { jsx: true },
          sourceType: 'module',
        },
      },
      plugins: {
        'react-hooks': reactHooks as never,
        'react-refresh': reactRefresh,
        tailwindcss: tailwind,
        '@eslint-community/eslint-comments': eslintComments,
        llfunnel: plugin,
      },
      rules: {
        ...js.configs.recommended.rules,
        ...rulesOf(reactHooks.configs.recommended),
        ...rulesOf(tailwind.configs.recommended),
        '@eslint-community/eslint-comments/require-description': 'error',
        'react-refresh/only-export-components': [reactRefreshLevel, { allowConstantExport: true }],
        'no-unused-vars': 'off',
        'tailwindcss/no-custom-classname': 'off',
        'no-restricted-syntax': ['error', ...baseRestrictedSyntax],
      },
      settings: {
        tailwindcss: {
          cssConfigPath: join(options.tailwindCss),
        },
      },
    },
    ...tseslint.configs.recommended,
    reactYouMightNotNeedAnEffect.configs.recommended,
    {
      rules: atError(reactYouMightNotNeedAnEffect.configs.recommended.rules),
    },
    eslintReact.configs['recommended-typescript'],
    {
      rules: {
        ...atError(rulesOf(eslintReact.configs['recommended-typescript'])),
        ...reactHooksAuthoritativeRules,
      },
    },
    {
      files: tsFiles,
      languageOptions: {
        parserOptions: {
          projectService: true,
          tsconfigRootDir: options.tsconfigRootDir,
        },
      },
      rules: {
        '@typescript-eslint/no-floating-promises':
          safeCalls.length > 0 ? ['error', { allowForKnownSafeCalls: safeCalls }] : 'error',
      },
    },
    prettier,
  ]

  return config as unknown as Config[]
}

export default llfunnelPreset
