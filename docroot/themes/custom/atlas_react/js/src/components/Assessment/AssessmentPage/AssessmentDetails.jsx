import React from "react";
import { Textbox } from "../../common";
import AssementHeader from "./AssesmentHeader";
import AssessmentResult from "./AssesmentResult";
import AssessmentQuestionaire from "./AssessmentQuestionaire";

const AssessmentDetails = () => {
  return (
    <>
      <AssementHeader />
      <div className="assessments-questions">
        <AssessmentQuestionaire />
      </div>
      <div className="assessments-results">
        <AssessmentResult />
      </div>

    </>
  );
};

export default AssessmentDetails;