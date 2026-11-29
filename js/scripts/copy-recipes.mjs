import { cpSync } from 'node:fs'

cpSync(new URL('../../recipes/', import.meta.url), new URL('../recipes/', import.meta.url), {
  recursive: true,
})
