import React, { Suspense } from "react";
import ReactDOM from "react-dom";
import { hot } from "react-hot-loader/root";
import Loader from "./components/common/Loader";

/* Import Components */

import App from "./App";

const pageLoader = (
  <div
  // style={{
  //   alignItems: "center",
  //   justifyContent: "center",
  // }}
  >
    <Loader />
  </div>
);

const Main = hot(() => <>{<></>}</>);

ReactDOM.render(
  <React.StrictMode>
    <Suspense fallback={<div>{pageLoader}</div>}>
      <App />
    </Suspense>
  </React.StrictMode>,
  document.getElementById("app")
);
