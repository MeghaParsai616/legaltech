import React, { useState, useEffect } from "react";
import { Textbox, Modal } from "../common";
import CloseIcon from "../../assets/icons/close.svg";
import LocationIcon from "../../assets/icons/location.svg";
import TreatmentIcon from "../../assets/icons/treatment.svg";
import API from "../../utils/API";
import { LOCATION_LIST_API, FACILITIES_LIST_API } from "../../utils/APIRouter";
import "../../../../scss/findTreatment.scss";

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
    const getData = setTimeout(() => {
      setLocationHandler(searchType, searchValue);
    }, 300);
    return () => clearTimeout(getData);
  }, [searchValue]);

  const searchWithLocationHandler = () => {
    api.post(LOCATION_LIST_API, { name: searchValue }).then((result) => {
      if (result && result.length) {
        result.forEach((data) => {
          data.value = highlight(searchValue, data[0]);
          data.zipCode = data[1];
        });

        setList([...result]);
        setOriginalList([...result]);
      } else {
        setList([]);
        setOriginalList([]);
      }
    });
  };
  const searchWithFacilityHandler = () => {
    api
      .get(`${FACILITIES_LIST_API}&name=${searchValue}`, {
        name: searchValue,
      })
      .then((result) => {
        if (result && result.length) {
          result.forEach((data) => {
            data.value = highlight(searchValue, data.name);
          });

          setList([...result]);
          setOriginalList([...result]);
        } else {
          setList([]);
          setOriginalList([]);
        }
      });
  };
  const setLocationHandler = (searchType, searchValue) => {
    if (searchValue.length > 3) {
      if (searchType === "location") {
        searchWithLocationHandler();
      } else {
        searchWithFacilityHandler();
      }
    } else {
      setList([]);
      setOriginalList([]);
    }
  };

  const searchTypeChangeHandler = (type) => {
    setSearchType(type);
    setLocationHandler(type, searchValue);
  };

  const handleSearchChange = (e) => {
    setSearchValue(e.target.value);
    //setLocationHandler(searchType, e.target.value);
  };

  const handleCloseClick = (e) => {
    setSearchValue("");
    setList([]);
    setOriginalList([]);
  };

  const highlight = (text, value) => {
    let index = value.toLowerCase().indexOf(text.toLowerCase());
    if (index >= 0) {
      let innerHTML =
        value.substring(0, index) +
        "<span class='highlight'>" +
        value.substring(index, index + text.length) +
        "</span>" +
        value.substring(index + text.length);
      return innerHTML;
    }
    return value;
    // let array = [];
    // let arrayList = JSON.parse(JSON.stringify(List));
    // arrayList.forEach((data) => {
    //   console.log(data.value)
    //   let index = data.value.toLowerCase().indexOf(text.toLowerCase());
    //   if (index >= 0) {
    //     let innerHTML = data.value;
    //     innerHTML =
    //       data.value.substring(0, index) +
    //       "<span class='highlight'>" +
    //       innerHTML.substring(index, index + text.length) +
    //       "</span>" +
    //       innerHTML.substring(index + text.length);
    //     data.name = innerHTML;
    //   }
    //   array.push(data);
    // });
    // setList([...array]);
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
        {searchValue.length > 3 && (
          <div className="dropdown_option_content">
            <div className="dropdown_option_list">
              {list.map(
                (data, index) =>
                  index < 5 && (
                    <div className="dropdown_option_location" key={index}>
                      {searchType === "location" ? (
                        <div>
                          <LocationIcon />
                          <span
                            dangerouslySetInnerHTML={{
                              __html: `${data.value}`,
                            }}
                            className="text"
                          ></span>
                          <span className="text">{data.zipCode}</span>
                        </div>
                      ) : (
                        <div>
                          <TreatmentIcon />
                          <span
                            dangerouslySetInnerHTML={{
                              __html: `${data.value}`,
                            }}
                            className="text"
                          ></span>
                          <span className="text">Treatment</span>
                        </div>
                      )}
                    </div>
                  )
              )}
            </div>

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
          </div>
        )}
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
      {/* <button variant="primary" onClick={handleShow}>
        open modal
      </button> */}
    </div>
  );
};

export default FindTreatment;
