import React from 'react'
import ReactDOM from 'react-dom'
import { hot } from 'react-hot-loader/root';
import FindTreatment from './components/FindTreatment/FindTreatment';
/* Import Components */
import DrupalProjectStats from './components/DrupalProjectStats';
import NodeListOnly from "./components/NodeListOnly";
import NodeReadWrite from "./components/NodeReadWrite";
import RandomImg from './components/FindTreatment/RandomImg';

const Main = hot(() => (
  <>
    
    {
      <></>
    }
    
  </>
));

ReactDOM.render(<Main/>, document.getElementById('react-app'));
ReactDOM.render(<FindTreatment/>, document.getElementById('find-treatment'));
ReactDOM.render(<RandomImg/>, document.getElementById('random-images'));
