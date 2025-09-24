import { createRoot } from 'react-dom/client';
import { BrowserRouter } from 'react-router-dom';
import { HelmetProvider } from 'react-helmet-async';

//
import { Provider } from 'react-redux';
import { toast } from 'react-toastify';
import { ConfigProvider } from 'antd';
import locale from 'antd/locale/pt_BR';
import App from './App';
import * as serviceWorker from './serviceWorker';
import reportWebVitals from './reportWebVitals';
import store from './store/store';

import './index.css'

toast.configure({
  autoClose: 3000,
  draggable: false,
  position: 'top-right',
  hideProgressBar: false,
  closeOnClick: true,
  rtl: false,
  pauseOnHover: true
})

const preloadedState = window.__PRELOADED_STATE__

// ----------------------------------------------------------------------

const root = createRoot(document.getElementById('root'));

root.render(
  <HelmetProvider>
      <BrowserRouter>
        <Provider store={store} serverState={preloadedState} >
          <ConfigProvider locale={locale}>
            <App />
          </ConfigProvider>
        </Provider>
      </BrowserRouter>
  </HelmetProvider>
);

// If you want to enable client cache, register instead.
serviceWorker.unregister();

// If you want to start measuring performance in your app, pass a function
// to log results (for example: reportWebVitals(console.log))
// or send to an analytics endpoint. Learn more: https://bit.ly/CRA-vitals
reportWebVitals();
