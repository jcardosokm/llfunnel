import { describe, expect, it } from 'vitest'
import { llfunnelNoAsyncThunk } from '../../src/opt-in.js'
import { lint } from './lint.js'

const thunkImport = "import { createAsyncThunk } from '@reduxjs/toolkit'\n"

describe('llfunnelNoAsyncThunk', () => {
  it('rejects createAsyncThunk in a slice', () => {
    const messages = lint(
      llfunnelNoAsyncThunk(),
      `${thunkImport}\nexport const loadOrders = createAsyncThunk('orders/load', async () => [])\n`,
      'src/features/orders/ordersSlice.ts',
    )

    expect(messages.map((message) => message.ruleId)).toEqual(['no-restricted-imports'])
    expect(messages[0]?.message).toContain('migrate the slice to RTK Query')
  })

  it('accepts createAsyncThunk in a default exempt file', () => {
    const messages = lint(
      llfunnelNoAsyncThunk(),
      thunkImport,
      'src/features/auth/authSlice.ts',
    )

    expect(messages).toEqual([])
  })

  it('accepts other Redux Toolkit imports', () => {
    const messages = lint(
      llfunnelNoAsyncThunk(),
      "import { createSlice } from '@reduxjs/toolkit'\n",
      'src/features/orders/ordersSlice.ts',
    )

    expect(messages).toEqual([])
  })

  it('accepts createAsyncThunk in a configured exempt file', () => {
    const messages = lint(
      llfunnelNoAsyncThunk({ exemptFiles: ['**/features/orders/ordersSlice.ts'] }),
      thunkImport,
      'src/features/orders/ordersSlice.ts',
    )

    expect(messages).toEqual([])
  })
})
