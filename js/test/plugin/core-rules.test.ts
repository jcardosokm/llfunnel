import { RuleTester } from '@typescript-eslint/rule-tester'
import { afterAll, describe, it } from 'vitest'
import { noFetchInEffect } from '../../src/plugin/rules/no-fetch-in-effect.js'
import { noHardcodedText } from '../../src/plugin/rules/no-hardcoded-text.js'

RuleTester.afterAll = afterAll
RuleTester.describe = describe
RuleTester.it = it

const ruleTester = new RuleTester({
  languageOptions: { parserOptions: { ecmaFeatures: { jsx: true } } },
})

describe('core rules', () => {
  ruleTester.run('no-hardcoded-text', noHardcodedText, {
    valid: [
      { code: "<button>{t('common.save')}</button>" },
      { code: '<span>3</span>' },
      { code: '<span>{count}</span>' },
      { code: '<input placeholder={t("search.placeholder")} />' },
      { code: '<img alt={t("logo.alt")} />' },
      { code: '<input placeholder="3" />' },
      { code: '<span>OK</span>', options: [{ allowedText: '^OK$' }] },
    ],
    invalid: [
      {
        code: '<button>Save</button>',
        errors: [{ messageId: 'text', data: { text: 'Save' } }],
      },
      {
        code: '<input placeholder="Search" />',
        errors: [{ messageId: 'attribute', data: { attribute: 'placeholder', text: 'Search' } }],
      },
      {
        code: '<input placeholder={"Search"} />',
        errors: [{ messageId: 'attribute', data: { attribute: 'placeholder', text: 'Search' } }],
      },
      {
        code: '<img alt="Company logo" />',
        errors: [{ messageId: 'attribute', data: { attribute: 'alt', text: 'Company logo' } }],
      },
      {
        code: '<button aria-label="Close">X</button>',
        errors: [
          { messageId: 'attribute', data: { attribute: 'aria-label', text: 'Close' } },
          { messageId: 'text', data: { text: 'X' } },
        ],
      },
    ],
  })

  ruleTester.run('no-fetch-in-effect', noFetchInEffect, {
    valid: [
      { code: 'useEffect(() => { setReady(true) }, [])' },
      { code: "const load = () => fetch('/api/orders')" },
      { code: "apiClient.get('/api/orders')" },
      { code: "useEffect(() => { fetchOrders() }, [])" },
      { code: "useEffect(() => { void queryClient.fetchQuery({ queryKey: ['orders'] }) }, [])" },
    ],
    invalid: [
      {
        code: "useEffect(() => { fetch('/api/orders') }, [])",
        errors: [{ messageId: 'fetchInEffect', data: { client: 'fetch', hook: 'useEffect' } }],
      },
      {
        code: "useEffect(() => { void apiClient.get('/api/orders') }, [])",
        errors: [{ messageId: 'fetchInEffect', data: { client: 'apiClient', hook: 'useEffect' } }],
      },
      {
        code: "useLayoutEffect(function () { fetch('/api/orders') }, [])",
        errors: [{ messageId: 'fetchInEffect', data: { client: 'fetch', hook: 'useLayoutEffect' } }],
      },
      {
        code: "React.useEffect(() => { fetch('/api/orders') }, [])",
        errors: [{ messageId: 'fetchInEffect', data: { client: 'fetch', hook: 'useEffect' } }],
      },
      {
        code: "useEffect(() => { const run = async () => { await fetch('/api/orders') }; void run() }, [])",
        errors: [{ messageId: 'fetchInEffect', data: { client: 'fetch', hook: 'useEffect' } }],
      },
      {
        code: "useEffect(() => { http.get('/api/orders') }, [])",
        options: [{ clientNames: ['http'] }],
        errors: [{ messageId: 'fetchInEffect', data: { client: 'http', hook: 'useEffect' } }],
      },
      {
        code: "useQueryEffect(() => { fetch('/api/orders') }, [])",
        options: [{ hookNames: ['useQueryEffect'] }],
        errors: [{ messageId: 'fetchInEffect', data: { client: 'fetch', hook: 'useQueryEffect' } }],
      },
    ],
  })
})
