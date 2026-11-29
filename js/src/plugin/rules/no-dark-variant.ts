import { ESLintUtils, type TSESTree } from '@typescript-eslint/utils'
import { enclosingClassNameAttribute, isClassHelperArgument, stringValue } from '../lib/strings.js'
import { parseUtility } from '../lib/tokens.js'

export const noDarkVariant = ESLintUtils.RuleCreator.withoutDocs({
  meta: {
    type: 'problem' as const,
    docs: {
      description: 'Disallow dark: variants; the semantic tokens handle both modes.',
    },
    messages: {
      darkVariant: 'No dark: variants: "{{token}}" reverses the theme by hand. Remove it and use a semantic color token that handles both modes.',
    },
    schema: [],
  },
  defaultOptions: [],
  create(context) {
    const check = (node: TSESTree.Node): void => {
      const value = stringValue(node)
      if (value === null || value.includes('dark:') === false) return
      if (enclosingClassNameAttribute(node) === null && isClassHelperArgument(node) === false) return

      for (const token of value.split(/\s+/).filter(Boolean)) {
        if (parseUtility(token).variants.includes('dark')) {
          context.report({ node, messageId: 'darkVariant', data: { token } })
        }
      }
    }

    return {
      Literal: (node) => node.type === 'Literal' && check(node),
      TemplateLiteral: (node) => check(node),
    }
  },
})
