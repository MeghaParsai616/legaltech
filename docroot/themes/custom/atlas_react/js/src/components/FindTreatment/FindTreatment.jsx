import React, { useState, useEffect } from "react";
import { Textbox, Modal } from "../common";
import CloseIcon from "../../assets/icons/close.svg";
import LocationIcon from "../../assets/icons/location.svg";
import TreatmentIcon from "../../assets/icons/treatment.svg";
import API from "../../utils/API";
import { LOCATION_LIST_API } from "../../utils/APIRouter";
import "./FindTreatment.scss";

let api = new API();
const FindTreatment = () => {
  const [searchValue, setSearchValue] = useState("");
  const [show, setShow] = useState(false);
  const handleModalClose = () => setShow(false);
  const handleShow = () => setShow(true);
  const [list, setList] = useState([]);
  const [originalList, setOriginalList] = useState([]);
  const [searchType, setSearchType] = useState("location");

  useEffect(() => {
    setLocationHandler(searchType);
  }, []);

  const setLocationHandler = (searchType) => {
    let list = [];
    if (searchType === "location") {
      
      list = [
        {
          name: "Philadelphia,",
          zipCode: "MI 39350",
        },
        {
          name: "India,",
          zipCode: "MI 233",
        },
        {
          name: "Philadelphia,",
          zipCode: "MI 23232",
        },
      ];
      list.forEach((data) => {
        data.value = data.name + " " + data.zipCode;
      });
    } else {
      list = [
        {
          value: "Philadelphia,",
        },
        {
          value: "India,",
        },
        {
          value: "Philadelphia,",
        },
      ];
    }

    setList([...list]);
    setOriginalList([...list]);
  };

  const searchTypeChangeHandler = (type) => {
    setSearchType(type);
    setLocationHandler(type);
  };

  const handleSearchChange = (e) => {
    setSearchValue(e.target.value);
    highlight(e.target.value);
    if(e.target.value.length > 3)
      api.post(LOCATION_LIST_API, { name: searchValue }).then((result) => {
        if(result && result.length){
          console.log(result[0], "result");
          list.forEach((data) => {
            data.value = data.name + " " + data.zipCode;
          });
        }
      });
  };

  const handleCloseClick = (e) => {
    setSearchValue("");
  };

  const highlight = (text) => {
    let array = [];
    let arrayList = JSON.parse(JSON.stringify(originalList));
    arrayList.forEach((data) => {
      let index = data.value.toLowerCase().indexOf(text.toLowerCase());
      if (index >= 0) {
        let innerHTML = data.value;
        innerHTML =
          data.value.substring(0, index) +
          "<span class='highlight'>" +
          innerHTML.substring(index, index + text.length) +
          "</span>" +
          innerHTML.substring(index + text.length);
        data.value = innerHTML;
      }
      array.push(data);
    });
    setList([...array]);
  };

  return (
    <div className="dropdown">
      <div className="dropdown_content">
        <Textbox
          label="Enter location or facility name"
          icon=""
          value={searchValue}
          onChange={handleSearchChange}
        />
        {searchValue && (
          <CloseIcon className="close_icon" onClick={handleCloseClick} />
        )}
        <div className="dropdown_option_content">
          {list.map((data, index) => (
            <div className="dropdown_option_location" key={index}>
              {searchType === "location" ? (
                <div>
                  <LocationIcon />
                  <span
                    dangerouslySetInnerHTML={{ __html: `${data.value}` }}
                    className="text"
                  ></span>
                </div>
              ) : (
                <div>
                  <TreatmentIcon />
                  <span
                    dangerouslySetInnerHTML={{ __html: `${data.value}` }}
                    className="text"
                  ></span>
                  Treatment
                </div>
              )}
            </div>
          ))}

          {searchValue.length > 2 && (
            <div className="search_text">
              {searchType === "location" ? (
                <span onClick={() => searchTypeChangeHandler("treatment")}>
                  Find facility name with: <strong>“{searchValue}” </strong>
                </span>
              ) : (
                <span onClick={() => searchTypeChangeHandler("location")}>
                  Find location name with: <strong>“{searchValue}” </strong>
                </span>
              )}
            </div>
          )}
        </div>
      </div>
      {show && (
        <Modal show={show} handleClose={handleModalClose}>
          <div className="info_modal_body">
            <h2 className="modal_title">Let's try something else.</h2>
            <p className="modal_description">
              We weren't able to match you to a facility within ATLAS. Please
              check{" "}
              <a href="https://findtreatment.gov/" target="_blank">
                this resource
              </a>{" "}
              to find the help you need.
            </p>
          </div>
        </Modal>
      )}
      <button variant="primary" onClick={handleShow}>
        open modal
      </button>
    </div>
  );
};

export default FindTreatment;
