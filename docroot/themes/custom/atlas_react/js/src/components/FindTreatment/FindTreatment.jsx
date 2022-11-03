import React, { useState } from "react";
import { Textbox } from "../common";
//import { Button } from "react-bootstrap";
//import InfoModal from "./Modal/InfoModal";
import "./FindTreatment.scss";
// import Img from "../../assets/images/Ellipse.jpg";
// import RoundImg from "../../assets/images/Ellipse2.jpg";
// import PlayIcon from "../../assets/icons/play.svg";
// import DotIcon from "../../assets/icons/dot.svg";
import CloseIcon from "../../assets/icons/close.svg"
import LocationIcon from "../../assets/icons/location.svg";

const FindTreatment = () => {
  const [searchValue, setSearchValue] = useState("");
  const list = [
    {
      name:'Philadelphia,',
      zipCode:'MI 39350'
    },
    {
      name:'India,',
      zipCode:'MI 233'
    },
    {
      name:'Philadelphia,',
      zipCode:'MI 23232'
    }
  ]
  
  //const [show, setShow] = useState(false);
  //const handleModalClose = () => setShow(false);
  //const handleShow = () => setShow(tru  e);
  const handleSearchChange = (e) => {
    setSearchValue(e.target.value);
  };
  const handleCloseClick = (e) => {
    setSearchValue('');
  };
  return (
    // <div className="find_treatment_container row">
    //   <div className="left_container col-md-6">
    //     <h1 className="title">Let's find treatment that's right for you.</h1>
    //     <p className="sub_title">Where should we search?</p>
        <div className="dropdown">
          <div className="dropdown_content">
            <Textbox
              label="Enter location or facility name"
              icon=""
              value={searchValue}
              onChange={handleSearchChange}
            />
            {searchValue && <CloseIcon className="close_icon" onClick={handleCloseClick}/>}
            <div className="dropdown_option_content">
              <div className="dropdown_option_location">
                <div>
                  <LocationIcon />
                  <span>Philadelphia, MI 39350</span>
                </div>
              </div>
              <div className="dropdown_option_location">
                <LocationIcon />
                <span>Philadelphia, MI 39350</span>
              </div>
              <div className="search_text">
                Find facility name with: <strong>“philadelphia” </strong>
              </div>
            </div>
          </div>
        </div>
      // </div>
      // <div className="right_container col-md-6">
      //   <div className="image_container">
      //     <img src={RoundImg} alt=",," />
      //     <div className="video_image">
      //       <div className="play_button">
      //         <span>
      //           <PlayIcon />
      //           Play Video
      //         </span>
      //       </div>
      //       <img src={Img} alt=",," className="back_image" />
      //     </div>
      //   </div>

      //   <div className="not_alone">
      //     <strong>You're not alone. </strong>
      //     <span>
      //       <DotIcon />
      //       Hear from others who have been where you are.
      //     </span>
      //   </div>
      // </div>

    //  Info Modal 
    //   <Button variant="primary" onClick={handleShow}>
    //     open modal
    //   </Button>
    //   <InfoModal show={show} handleClose={handleModalClose} />
    //   */}
    // </div>
  );
};

export default FindTreatment;
