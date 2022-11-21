import React from "react";
import RandomImg from "./RandomImg";

export const Facility = () => {
  return (
    <>
      <div className="featured_block">
        <div className="row understanding_treatment">
          <div className="left_container col-lg-5 col-md-6 col-sm-12">
            <RandomImg />
          </div>

          <div className="right_container col-lg-7 col-md-6 col-sm-12">
            <h3 className="understanding_treatment_heading">
              Understanding treatment can be hard but it is{" "}
              <span className="understanding_treatment--textcolor">vital</span>.
            </h3>

            <p className="understanding_treatment_para">
              We can help you find the right type that helps...
            </p>

            <div className="find_type">
              <div className="find_type-items item1">
                handle withdrawal safely
              </div>

              <div className="find_type-items item2">
                manage emotional&nbsp;and physical health
              </div>

              <div className="find_type-items item3">
                reduce the risk of relapse
              </div>

              <div className="find_type-items item4">be well</div>
            </div>
          </div>
        </div>
      </div>
    </>
  );
};
