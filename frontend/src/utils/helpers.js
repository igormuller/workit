export const getParam = (param) => {
    const urlParams = new URLSearchParams(window.location.search)
    return urlParams.get(param)
}

export const sleep = (time) =>
  new Promise((res) => setTimeout(res, time));

export const getUrlPathName = () => window.location.pathname

export const getCurrentOrigin = (path = null) => `${window.location.origin}${path}`