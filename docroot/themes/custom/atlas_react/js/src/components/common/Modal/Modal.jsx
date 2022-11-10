import React from "react";
import CloseIcon from "../../../assets/icons/close.svg";
import "../../../../../scss/modal.scss";


export const Modal = (props) => {
  const handleClose = () => props.handleClose();
  return (
    <>
      <style>{`body{
          overflow:hidden
        `}</style>
      <div id="myModal" className="modal">
        <div className="modal-content">
          <div className="close">
            <span onClick={handleClose}>
              Close
              <CloseIcon />
            </span>
          </div>
          {props.children}
        </div>
      </div>
    </>
  );
};

