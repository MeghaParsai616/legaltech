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
      <div className="container">
        <div className="assessments-questions_block">
          <div className="assessments-questions_block-content">
            <h1 className="assessments-questions_block-content-heading">
              Which of these are causing problems?
            </h1>
            <p className="assessments-questions_block-content-text">
              Many people use more than one. Knowing which ones helps us find
              the right treatment.
            </p>
            <div className="assessments-questions_block-content-tabs questions-1">
              <button type="button" className="btn">
                Alcohol
              </button>
              <button type="button" className="btn">
                Heroin/Fentanyl
              </button>
              <button type="button" className="btn">
                Pain Meds (e.g., Oxy)
              </button>
              <button type="button" className="btn">
                Cocaine
              </button>
              <button type="button" className="btn">
                Meth
              </button>
              <button type="button" className="btn">
                Benzos/Sedatives
              </button>
              <button type="button" className="btn">
                Marijuana/THC
              </button>
            </div>
            <div className="assessments-questions_block-content-dropdown">
              <input
                type="text"
                className="form-control"
                placeholder="Type substances here or choose from above"
              />
            </div>
            <div className="assessments-questions_block-content-button">
              <button
                type="button"
                className="btn btn-primary-mid"
                onClick={confirm}
              >
                Next
              </button>
            </div>
          </div>
          <div className="progress">
            <div className="progress-bar bg-orange"></div>
            <div className="progress-bar bg-gray"></div>
            <div className="progress-bar bg-gray"></div>
            <div className="progress-bar bg-gray"></div>
            <div className="progress-bar bg-gray"></div>
            <div className="progress-bar bg-gray"></div>
            <div className="progress-bar bg-gray"></div>
            <div className="progress-bar bg-gray"></div>
            <div className="progress-bar bg-gray"></div>
            <div className="progress-bar bg-gray"></div>
          </div>
        </div>
      </div>
    </>
  );
};

export default AssessmentQuestionaire;
