export interface StylelintOptions {
  forbidImportant?: boolean
  disallowedFunctions?: string[]
  allowDuplicateSelectors?: boolean
}

export interface StylelintConfig {
  extends: string[]
  rules: Record<string, unknown>
}

export const sharedStylelintConfig = (options: StylelintOptions = {}): StylelintConfig => {
  const { forbidImportant = true, disallowedFunctions = ['rgba'], allowDuplicateSelectors = false } = options

  return {
    extends: ['stylelint-config-standard'],
    rules: {
      'import-notation': null,
      'no-descending-specificity': null,
      'at-rule-no-unknown': [
        true,
        {
          ignoreAtRules: ['tailwind', 'apply', 'layer', 'custom-variant', 'theme', 'reference', 'plugin'],
        },
      ],
      'at-rule-prelude-no-invalid': [true, { ignoreAtRules: ['apply'] }],
      'rule-empty-line-before': ['always', { except: ['first-nested'] }],
      ...(forbidImportant ? { 'declaration-no-important': true } : {}),
      ...(disallowedFunctions.length > 0 ? { 'function-disallowed-list': disallowedFunctions } : {}),
      ...(allowDuplicateSelectors ? { 'no-duplicate-selectors': null } : {}),
    },
  }
}

export default sharedStylelintConfig
