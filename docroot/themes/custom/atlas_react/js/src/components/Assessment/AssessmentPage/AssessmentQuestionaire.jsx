import React from "react";
import { useNavigate, Link, useLocation } from "react-router-dom";

const AssessmentQuestionaire = () => {
  const navigate = useNavigate();

  const location = useLocation();
  console.log(location);
  const confirm = (e) => {
    navigate({
      path: "/assessment",
      hash: "#step-1",
    });
  };
  return (
    <>
      <div>Questions</div>
      <button onClick={confirm}>Next</button>
    </>
  );
};

export default AssessmentQuestionaire;
