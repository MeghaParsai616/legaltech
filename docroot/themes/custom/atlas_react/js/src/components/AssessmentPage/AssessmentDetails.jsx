import React, {useState, useRef} from "react";
import AssementHeader from "./AssesmentHeader";
import AssessmentResult from "./AssesmentResult";
import AssessmentQuestionaire from "./AssessmentQuestionaire";
import DownArrow from "../../assets/icons/downarrow.svg";
import UpArrow from "../../assets/icons/uparrow.svg";

const AssessmentDetails = () => {
  const [showResults, setShowResults] = React.useState(false);
  window.scrollTo(0, document.body.scrollHeight);
  const scrollToBottom = () => {
    window.scrollTo({
      top: document.documentElement.scrollHeight,
      behavior: 'smooth',
    });
  };
  
  return (
    <>
      <AssementHeader />
      <div className="assessments-questions">
        <AssessmentQuestionaire />
      </div>
      <div className="assessment-seeresults">
      <div onClick={()=> setShowResults(!showResults)}><span>see my results so far... <div className="circle">  {showResults ? <DownArrow /> : <UpArrow />} </div></span></div> 
      </div>
      {showResults && (
         <div className="assessments-results">
         <AssessmentResult />
       </div> 
     )}
  </>
  );
};

export default AssessmentDetails;
