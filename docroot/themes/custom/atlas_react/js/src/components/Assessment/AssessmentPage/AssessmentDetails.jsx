import React from "react";
import { Textbox } from "../../common";
import AssementHeader from "./AssesmentHeader";
import AssessmentResult from "./AssesmentResult";
import AssessmentQuestionaire from "./AssessmentQuestionaire";

const AssessmentDetails = () => {
  return (
    <>
      <AssementHeader />
      <AssessmentQuestionaire />
      <AssessmentResult />
    </>
  );
};

export default AssessmentDetails;
