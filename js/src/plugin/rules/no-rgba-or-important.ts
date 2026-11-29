import { ESLintUtils, type TSESTree } from '@typescript-eslint/utils'
import { enclosingClassNameAttribute, isClassHelperArgument, stringValue } from '../lib/strings.js'
import { parseUtility } from '../lib/tokens.js'

const RGBA = /\brgba\s*\(/
const IMPORTANT = /!important\b/i

export const noRgbaOrImportant = ESLintUtils.RuleCreator.withoutDocs({
  meta: {
    type: 'problem' as const,
    docs: {
      description: 'Disallow rgba() and !important in styles and Tailwind classes.',
    },
    messages: {
      rgba: 'No rgba(): write rgb(0 0 0 / 50%) instead so the alpha is explicit and themeable.',
      important: 'No !important or !-prefixed class: "{{token}}" outranks the cascade. Fix the specificity or the token instead.',
    },
    schema: [],
  },
  defaultOptions: [],
  create(context) {
    const check = (node: TSESTree.Node): void => {
      const value = stringValue(node)
      if (value === null) return
      if (RGBA.test(value)) {
        context.report({ node, messageId: 'rgba' })
        return
      }
      if (IMPORTANT.test(value)) {
        context.report({ node, messageId: 'important', data: { token: '!important' } })
        return
      }
      if (enclosingClassNameAttribute(node) === null && isClassHelperArgument(node) === false) return

      for (const token of value.split(/\s+/).filter(Boolean)) {
        const utility = parseUtility(token)
        if (utility.important) context.report({ node, messageId: 'important', data: { token } })
      }
    }

    return {
      Literal: (node) => node.type === 'Literal' && check(node),
      TemplateLiteral: (node) => check(node),
    }
  },
})
