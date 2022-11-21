import React, { useState, useEffect } from "react";
import { Textbox, Modal } from "../common";
import CloseIcon from "../../assets/icons/close.svg";
import LocationIcon from "../../assets/icons/location.svg";
import TreatmentIcon from "../../assets/icons/treatment.svg";
import API from "../../utils/API";
import Img from "../../assets/images/Ellipse.jpg";
import RoundImg from "../../assets/images/Ellipse2.jpg";
import PlayIcon from "../../assets/icons/play.svg";
import DotIcon from "../../assets/icons/dot.svg";
import Geocode from "react-geocode";

import {
  FACILITIES_LIST_API,
  GOOGLE_AUTO_COMPLATE_API,
  GOOGLE_API_KEY,
} from "../../utils/APIRouter";

let api = new API();
const FindTreatment = () => {
  const [searchValue, setSearchValue] = useState("");
  const [show, setShow] = useState(false);
  const [showIframe, setIframeShow] = useState(false);
  const handleInfoModalClose = () => setShow(false);
  const handleInfoModalOpen = () => setShow(true);

  const handleIframeModalClose = () => setIframeShow(false);
  const handleIframeShow = () => setIframeShow(true);
  const [list, setList] = useState([]);
  const [originalList, setOriginalList] = useState([]);
  const [searchType, setSearchType] = useState("location");
  const [locationError, setLocationError] = useState("");
  const [facilityError, setFacilityError] = useState("");
  const [totalCount, setTotalCount] = useState(0);
  const iFrameUrl =
    "https://player.vimeo.com/video/461421756?autoplay=1&loop=1&autopause=0&api=1&controls=1&muted=1?playsinline=0";
  const [iframSrc, setIframeUrl] = useState("");

  const CloseModal = (e) => {
    setIframeUrl("");
  };
  const OpenModal = (e) => {
    setIframeUrl(iFrameUrl);
  };

  useEffect(() => {
    const getData = setTimeout(() => {
      setLocationHandler(searchType, searchValue);
    }, 300);
    return () => clearTimeout(getData);
  }, [searchValue]);

  const searchWithLocationHandler = () => {
    //setLocationError("");
    var service = new google.maps.places.AutocompleteService();
    service.getPlacePredictions(
      {
        input: searchValue,
        types: ["geocode"],
        componentRestrictions: { country: "us" },
      },
      function (predictions, status) {
        setSearchType("location");
        if (status == google.maps.places.PlacesServiceStatus.OK) {
          let result = [...predictions];
          console.log(result, "result");
          result.forEach((data) => {
            let res = highlight(searchValue, data.description);
            data.value = res.value;
            data.order = res.order;
          });
          result.sort((a, b) => (a.order > b.order ? -1 : 1));
          setTotalCount(result.length);
          setLocationError("");
          const slicedArray = result.slice(0, 15);
          setList([...slicedArray]);
          setOriginalList([...slicedArray]);
          let myDiv = document.getElementById("containerDiv");
          myDiv.scrollTop = 0;
        } else {
          setList([]);
          setOriginalList([]);
          setLocationError("No location found with name: ");
          setTotalCount(0);
        }
      }
    );
  };
  const searchWithFacilityHandler = () => {
    //setFacilityError("");
    api
      .get(`${FACILITIES_LIST_API}&name=${searchValue}`, {
        name: searchValue,
      })
      .then((result) => {
        setSearchType("facility");
        if (result && result.rows && result.rows.length) {
          result.rows.forEach((data) => {
            let res = highlight(searchValue, data.name);
            data.value = res.value;
          });
          setFacilityError("");
          setList([...result.rows]);
          setOriginalList([...result.rows]);
          setTotalCount(result.pager.total_items);
          let myDiv = document.getElementById("containerDiv");
          myDiv.scrollTop = 0;
        } else {
          setList([]);
          setOriginalList([]);
          setFacilityError("No facility found with name: ");
          setTotalCount(0);
        }
      });
  };
  const setLocationHandler = (searchType, searchValue) => {
    if (searchValue.length > 2) {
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
    setFacilityError("");
    setLocationError("");
    setTotalCount(0);
  };

  const highlight = (text, value) => {
    value = value.replace("&#039;", "'");
    let index = value.toLowerCase().indexOf(text.toLowerCase());
    if (index >= 0) {
      let innerHTML =
        value.substring(0, index) +
        "<span class='highlight'>" +
        value.substring(index, index + text.length) +
        "</span>" +
        value.substring(index + text.length);
      return { value: innerHTML, order: 1 };
    }
    return { value: value, order: 0 };
    // let array = [];
    // let arrayList = JSON.parse(JSON.stringify(List));
    // arrayList.forEach((data) => {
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
  const checkLocationRangeHandler = (description) => {
    Geocode.setApiKey(GOOGLE_API_KEY);
    Geocode.enableDebug();

    Geocode.fromAddress(description).then(
      (response) => {
        if (response.status === "OK") {
          let { lat, lng } = response.results[0].geometry.location;
          api
            .get(
              `${FACILITIES_LIST_API}&field_facility_geofield_proximity[value]=250&field_facility_geofield_proximity[source_configuration][origin][lat]=${lat}&field_facility_geofield_proximity[source_configuration][origin][lon]=${lng}`
            )
            .then((result) => {
              if (result && result.rows && result.rows.length) {
              } else {
                handleInfoModalOpen();
              }
            });
        }
      },
      (error) => {
        console.error(error);
      }
    );
  };

  return (
    <>
      <div className="container">
        <div className="find_treatment_container row">
          <div className="left_container col-md-6">
            <h1 className="title">
              Let's find treatment that's right for you.
            </h1>
            <div className="dropdown">
              <div className="dropdown_content">
                <Textbox
                  label="Enter location or facility name"
                  icon=""
                  value={searchValue}
                  onChange={handleSearchChange}
                  maxLength={256}
                />
                {searchValue && (
                  <CloseIcon
                    className="close_icon"
                    onClick={handleCloseClick}
                  />
                )}
                {searchValue.length > 2 && (
                  <div className="dropdown_option_content">
                    <div className="dropdown_option_list" id="containerDiv">
                      {list.length >= 1 && (
                        <div className="total_count">
                          <span>
                            Displaying <strong>{list.length}</strong> of{" "}
                            {totalCount}{" "}
                            {searchType === "location"
                              ? "Locations"
                              : "facilities"}
                          </span>
                        </div>
                      )}

                      {list.map((data, index) => (
                        <div className="dropdown_option_location" key={index}>
                          {searchType === "location" ? (
                            <div
                              onClick={() =>
                                checkLocationRangeHandler(data.description)
                              }
                              className="option"
                            >
                              <LocationIcon />
                              <span
                                dangerouslySetInnerHTML={{
                                  __html: `${data.value}`,
                                }}
                                className="text"
                              ></span>
                            </div>
                          ) : (
                            <div className="option">
                              <TreatmentIcon />
                              <span
                                dangerouslySetInnerHTML={{
                                  __html: `${data.value} `,
                                }}
                                className="text"
                              ></span>
                            </div>
                          )}
                        </div>
                      ))}
                      {searchType === "location"
                        ? locationError && (
                            <div className="dropdown_option_location no_location">
                              <LocationIcon />
                              <span className="text">
                                {locationError}{" "}
                                <strong>"{searchValue}" </strong>
                              </span>
                            </div>
                          )
                        : facilityError && (
                            <div className="dropdown_option_location no_location">
                              <TreatmentIcon />
                              <span className="text">
                                {facilityError}{" "}
                                <strong>"{searchValue}" </strong>
                              </span>
                            </div>
                          )}
                    </div>

                    <div className="search_text">
                      {searchType === "location" ? (
                        <span
                          onClick={() => searchTypeChangeHandler("treatment")}
                        >
                          Find facility name with:{" "}
                          <strong>"{searchValue}" </strong>
                        </span>
                      ) : (
                        <span
                          onClick={() => searchTypeChangeHandler("location")}
                        >
                          Find location with: <strong>"{searchValue}" </strong>
                        </span>
                      )}
                    </div>
                  </div>
                )}
              </div>
            </div>
          </div>
          <div className="right_container col-md-6">
            <div className="image_container">
              <img src={RoundImg} alt=",," />
              <div className="video_image">
                <div
                  className="play_button"
                  onClick={() => {
                    setIframeUrl(iFrameUrl);
                    setIframeShow(true);
                  }}
                >
                  <span>
                    <PlayIcon />
                    Play video
                  </span>
                </div>
                <img src={Img} alt=",," className="back_image" />
              </div>
            </div>

            <div className="not_alone">
              <strong>You're not alone. </strong>
              <span>
                <DotIcon />
                Hear from others who have been where you are.
              </span>
            </div>
          </div>
          {show && (
            <Modal show={show} handleClose={handleInfoModalClose}>
              <div className="info_modal_body">
                <h2 className="modal_title">Let's try something else.</h2>
                <p className="modal_description">
                  We weren't able to match you to a facility within ATLAS.
                  Please check{" "}
                  <a href="https://findtreatment.gov/" target="_blank">
                    this resource
                  </a>{" "}
                  to find the help you need.
                </p>
              </div>
            </Modal>
          )}
        </div>

        {showIframe && (
          <div className="i-frame-modal">
            <Modal show={showIframe} handleClose={handleIframeModalClose}>
              <div className="info_modal_body">
                <div className="iframe-div align-items-center justify-content-cente">
                  <iframe
                    src={iframSrc}
                    className="iframe-auto"
                    webkitallowfullscreen="true"
                    mozallowfullscreen="true"
                    allowFullScreen={true}
                  ></iframe>
                </div>
              </div>
            </Modal>
          </div>
        )}
      </div>
    </>
  );
};

export default FindTreatment;
