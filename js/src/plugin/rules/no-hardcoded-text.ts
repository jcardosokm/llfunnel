import { ESLintUtils, type TSESTree } from '@typescript-eslint/utils'
import { attributeName, stringValue } from '../lib/strings.js'

const DEFAULT_ATTRIBUTES = ['placeholder', 'title', 'aria-label', 'aria-description', 'alt', 'label']
const DEFAULT_ALLOWED_TEXT = '^[^\\p{L}]*$'

export interface HardcodedTextOptions {
  attributes?: string[]
  allowedText?: string
}

const normalize = (text: string): string => text.trim().replace(/\s+/g, ' ')

export const noHardcodedText = ESLintUtils.RuleCreator.withoutDocs({
  meta: {
    type: 'problem' as const,
    docs: {
      description: 'Disallow hardcoded user-facing text; render it through translation keys.',
    },
    messages: {
      text: 'Hardcoded text "{{text}}": move it to a translation key and render it with t().',
      attribute: 'Hardcoded {{attribute}} "{{text}}": move it to a translation key and pass t() instead.',
    },
    schema: [
      {
        type: 'object',
        properties: {
          attributes: { type: 'array', items: { type: 'string' }, minItems: 1 },
          allowedText: { type: 'string', minLength: 1 },
        },
        additionalProperties: false,
      },
    ],
  },
  defaultOptions: [{}],
  create(context) {
    const [options] = context.options as [HardcodedTextOptions | undefined]
    const attributes = new Set(options?.attributes ?? DEFAULT_ATTRIBUTES)
    const allowedText = new RegExp(options?.allowedText ?? DEFAULT_ALLOWED_TEXT, 'u')

    const isAllowed = (text: string): boolean => {
      const value = normalize(text)
      return value === '' || allowedText.test(value)
    }

    const checkValue = (node: TSESTree.JSXAttribute, name: string, value: TSESTree.JSXAttribute['value']): void => {
      if (value === null) return
      const text =
        value.type === 'Literal'
          ? typeof value.value === 'string'
            ? value.value
            : null
          : value.type === 'JSXExpressionContainer'
            ? stringValue(value.expression)
            : null
      if (text === null || isAllowed(text)) return
      context.report({ node, messageId: 'attribute', data: { attribute: name, text: normalize(text) } })
    }

    return {
      JSXText: (node) => {
        if (isAllowed(node.value)) return
        context.report({ node, messageId: 'text', data: { text: normalize(node.value) } })
      },
      JSXAttribute: (node) => {
        const name = attributeName(node)
        if (name === null || attributes.has(name) === false) return
        checkValue(node, name, node.value)
      },
    }
  },
})
