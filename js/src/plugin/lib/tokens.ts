export interface UtilityToken {
  raw: string
  variants: string[]
  base: string
  negative: boolean
  important: boolean
}

const splitVariants = (raw: string): { variants: string[]; rest: string } => {
  const variants: string[] = []
  let depth = 0
  let start = 0
  for (let index = 0; index < raw.length; index += 1) {
    const char = raw[index]
    if (char === '[' || char === '(') depth += 1
    else if (char === ']' || char === ')') depth -= 1
    else if (char === ':' && depth === 0) {
      variants.push(raw.slice(start, index))
      start = index + 1
    }
  }
  return { variants, rest: raw.slice(start) }
}

export const parseUtility = (raw: string): UtilityToken => {
  const { variants, rest } = splitVariants(raw)
  const important = rest.startsWith('!') || rest.endsWith('!')
  const withoutImportant = rest.replace(/^!/, '').replace(/!$/, '')
  const negative = withoutImportant.startsWith('-')
  return {
    raw,
    variants,
    base: negative ? withoutImportant.slice(1) : withoutImportant,
    negative,
    important,
  }
}

export const tokenize = (value: string): UtilityToken[] =>
  value
    .split(/\s+/)
    .filter(Boolean)
    .map(parseUtility)

export const findPaletteUtilities = (value: string, palette: RegExp): Array<{ token: UtilityToken; match: string }> => {
  const found: Array<{ token: UtilityToken; match: string }> = []
  for (const token of tokenize(value)) {
    const match = palette.exec(token.base)
    if (match?.[0] !== undefined) found.push({ token, match: match[0] })
  }
  return found
}
