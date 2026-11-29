import type { Config } from 'eslint/config'
import { baseRestrictedSyntax } from './preset.js'

const appFiles = ['**/*.{js,jsx,ts,tsx}']
const defaultSpecFiles = ['e2e/tests/**/*.ts']
const defaultPageNames = ['page', 'this.page']
const toastPackages = ['react-toastify', 'react-hot-toast', '@chakra-ui/toast']

export interface SonnerOptions {
  entryFile?: string
  forbiddenToastPackages?: string[]
}

export interface NoAsyncThunkOptions {
  exemptFiles?: string[]
}

export interface PlaywrightFixtureOptions {
  fixtureModule: string
  specFiles?: string[]
  forbiddenModules?: string[]
}

export interface NoRawLocatorOptions {
  specFiles?: string[]
  pageNames?: string[]
}

export const llfunnelSonner = (options: SonnerOptions = {}): Config[] => {
  const entryFile = options.entryFile ?? 'src/main.tsx'
  const forbiddenPackages = [...toastPackages, ...(options.forbiddenToastPackages ?? [])]

  return [
    {
      files: appFiles,
      rules: {
        'no-alert': 'error',
        'no-restricted-imports': [
          'error',
          {
            paths: forbiddenPackages.map((name) => ({
              name,
              message: 'Import toast from "sonner" only.',
            })),
          },
        ],
      },
    },
    {
      files: appFiles,
      ignores: [entryFile],
      rules: {
        'no-restricted-syntax': [
          'error',
          ...baseRestrictedSyntax,
          {
            selector: "JSXOpeningElement[name.name='Toaster']",
            message: `Render <Toaster /> only in ${entryFile}.`,
          },
        ],
      },
    },
  ]
}

export const llfunnelNoAsyncThunk = (options: NoAsyncThunkOptions = {}): Config[] => {
  const exemptFiles = options.exemptFiles ?? ['**/features/auth/authSlice.ts']

  return [
    {
      files: appFiles,
      ignores: exemptFiles,
      rules: {
        'no-restricted-imports': [
          'error',
          {
            paths: [
              {
                name: '@reduxjs/toolkit',
                importNames: ['createAsyncThunk'],
                message: 'createAsyncThunk is not allowed; migrate the slice to RTK Query.',
              },
            ],
          },
        ],
      },
    },
  ]
}

export const llfunnelPlaywrightFixture = (options: PlaywrightFixtureOptions): Config[] => {
  if (options.fixtureModule === undefined || options.fixtureModule === '') {
    throw new Error(
      'llfunnelPlaywrightFixture requires fixtureModule, the module that exports the Playwright test and expect fixtures.',
    )
  }

  const fixtureModule = options.fixtureModule
  const specFiles = options.specFiles ?? defaultSpecFiles
  const forbiddenModules = options.forbiddenModules ?? ['@playwright/test']

  return [
    {
      files: specFiles,
      rules: {
        'no-restricted-imports': [
          'error',
          {
            paths: forbiddenModules.map((name) => ({
              name,
              message: `Import test and expect from ${fixtureModule} instead of ${name}.`,
            })),
          },
        ],
      },
    },
  ]
}

const locatorSelector = (name: string): string => {
  const [head = '', ...rest] = name.split('.')
  const constraints: string[] = []
  let expression = 'callee.object'

  for (const property of rest.toReversed()) {
    constraints.push(`[${expression}.property.name='${property}']`)
    expression = `${expression}.object`
  }

  constraints.push(
    head === 'this' ? `[${expression}.type='ThisExpression']` : `[${expression}.name='${head}']`,
  )

  return `CallExpression[callee.property.name='locator']${constraints.join('')}`
}

export const llfunnelNoRawLocator = (options: NoRawLocatorOptions = {}): Config[] => {
  const specFiles = options.specFiles ?? defaultSpecFiles
  const pageNames = options.pageNames ?? defaultPageNames

  return [
    {
      files: specFiles,
      rules: {
        'no-restricted-syntax': [
          'error',
          ...pageNames.map((name) => ({
            selector: locatorSelector(name),
            message: `Do not call ${name}.locator(); use getByRole, getByLabel or getByTestId.`,
          })),
        ],
      },
    },
  ]
}
