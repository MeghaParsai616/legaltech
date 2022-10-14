import React, { useState } from "react";
import { Textbox } from "../common";
//import { Button } from "react-bootstrap";
//import InfoModal from "./Modal/InfoModal";
import "./FindTreatment.scss";
import Img from "../../assets/images/Ellipse.jpg";
import RoundImg from "../../assets/images/Ellipse2.jpg";
import PlayIcon from "../../assets/icons/play.svg";

const FindTreatment = () => {
  const [searchValue, setSearchValue] = useState("");
  //const [show, setShow] = useState(false);
  //const handleModalClose = () => setShow(false);
  //const handleShow = () => setShow(tru  e);
  console.log(Img);
  const handleSearchChange = (e) => {
    setSearchValue(e.target.value);
  };
  return (
    <div className="find_treatment_container">
      <div className="left_container">
        <h1 className="title">Let's find treatment that's right for you.</h1>
        <p className="sub_title">Where should we search?</p>
        <div className="dropdown">
          <div className="dropdown_content">
            <Textbox
              label="Enter City, State, ZIP or Facility Name"
              icon=""
              value={searchValue}
              onChange={handleSearchChange}
            />
          </div>
        </div>
      </div>
      <div className="right_container">
        <div className="image_container">
          <img src={RoundImg} alt=",," />
          <div className="video_image">
            <div className="play_button">
              <span>
                <PlayIcon />
                Play Video
              </span>
            </div>
            <img src={Img} alt=",," />
          </div>
        </div>

        <div className="not_alone">
          <strong>You're not alone. </strong>
          <ul>
            <li>
              <span>Hear from others who have been where you are.</span>
            </li>
          </ul>
        </div>
      </div>

      {/* Info Modal 
      <Button variant="primary" onClick={handleShow}>
        open modal
      </Button>
      <InfoModal show={show} handleClose={handleModalClose} />
      */}
    </div>
  );
};

export default FindTreatment;
