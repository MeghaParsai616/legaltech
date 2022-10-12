import React, { useState } from "react";
import { Button } from "react-bootstrap";
import InfoModal from "./Modal/InfoModal";
import "./FindTreatment.scss";

const FindTreatment = () => {
  const [show, setShow] = useState(false);
  const handleModalClose = () => setShow(false);
  const handleShow = () => setShow(true);

  return (
    <div className="find_treatment_container">
      {/* Info Modal */}
      <Button variant="primary" onClick={handleShow}>
        open modal
      </Button>
      <InfoModal show={show} handleClose={handleModalClose} />
    </div>
  );
};

export default FindTreatment;
