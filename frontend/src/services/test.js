import { get, post, put, del } from "../utils/axios"

export const getTest = async () => {
    await get('/test_example')
}

export const postTest = async () => {
    await post('/test_example')
}

export const putTest = async () => {
    await put('/test_example')
}

export const delTest = async () => {
    await del('/test_example')
}
