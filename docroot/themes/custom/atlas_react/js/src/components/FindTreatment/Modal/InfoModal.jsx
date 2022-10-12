import React, { useState } from "react";
import Modal from "react-bootstrap/Modal";
import CloseIcon from "../../../assets/icons/close.svg";

import "./InfoModal.scss";

const InfoModal = (props) => {
  const handleClose = () => props.handleClose();

  return (
    <>
      <Modal show={props.show} onHide={handleClose}>
        <Modal.Body>
          <div className="close">
            <span onClick={handleClose}>
              Close
              <CloseIcon />
            </span>
          </div>
          <h2 className="title">We're sorry.</h2>
          <p> We didn't find results that matched your search.</p>
          <div className="modal_content">
            <div className="modal_content_left">
              If you're looking for treatment outside DE, LA, FL, MA, NJ, NY,
              NC, OK, PA, and WV, <span>please visit findtreatment.gov.</span>
            </div>
            <div className="modal_content_right">
              If you are flexible about location, <span>please continue. </span>
            </div>
          </div>
        </Modal.Body>
      </Modal>
    </>
  );
};

export default InfoModal;
