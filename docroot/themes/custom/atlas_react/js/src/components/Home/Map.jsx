import React from "react";
import USA_MAP from "../../../../images/Map.png";

export const Map = () => {
  return (
    <>
      <div className="featured_block_one">
        <aside
          className="{{ container }} section clearfix"
          role="complementary"
        >
          <div className="row search_atlas ">
            <div className="left_container col-lg-5 col-md-6 col-sm-12">
              <h3 className="search_atlas-heading"> 'What is ATLAS?'</h3>

              <p className="search_atlas-para1">
                ATLAS is a resource to help people find addiction treatment that
                will meet their needs. As ATLAS grows, our goal is to provide
                support across all 50 states.
              </p>

              <p className="search_atlas-para2">
                If you're looking for treatment outside the states where ATLAS
                operates, please use{" "}
                <a href="https://findtreatment.gov/" target="_blank">
                  this resource
                </a>
                .
              </p>
            </div>

            <div className="right_container col-lg-7 col-md-6 col-sm-12">
              <img
                alt="Search atlas"
                className="img-fluid"
                data-entity-type="file"
                data-entity-uuid="1bcae258-2933-4d9e-a16b-9332ba58995d"
                src={USA_MAP}
              />
            </div>
          </div>
        </aside>
      </div>
    </>
  );
};
