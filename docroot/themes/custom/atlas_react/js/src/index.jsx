import React from 'react'
import ReactDOM from 'react-dom'
import { hot } from 'react-hot-loader/root';
import About from './components/aboutus';

/* Import Components */
import DrupalProjectStats from './components/DrupalProjectStats';
import NodeListOnly from "./components/NodeListOnly";
import NodeReadWrite from "./components/NodeReadWrite";

const Main = hot(() => (
  <>
    
    {
      <About />
    }
    
  </>
));

ReactDOM.render(<Main/>, document.getElementById('react-app'));
