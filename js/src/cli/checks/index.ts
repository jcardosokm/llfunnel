import type { Check } from '../check.js'
import { noEmojis } from './no-emojis.js'

export const checks: Check[] = [noEmojis]

export const findCheck = (name: string): Check | undefined => checks.find((check) => check.name === name)
