import React, { useState, useEffect } from "react";
import PaymentOptions from "./PaymentOptions";
const AssessmentFilter = () => {

    const [inputRange, setInputrange] = useState("250 miles");
    const [rangebar, setRangeBar] = useState("250");

    const onChangeHandler = (e) => {
        const track = document.querySelector('.track-inner');
        const calPercentage = (100 * (e.target.value)) / 250;
        track.style.width = `${calPercentage}%`
        setRangeBar(e.target.value);
        setInputrange(`${e.target.value} miles`);
    }
    useEffect(() => {
        const track = document.querySelector('.track-inner');
        const calPercentage = (100 * (250)) / 250;
        track.style.width = `${calPercentage}%`
    }, []);

    return (
        <>
            <h4>Refine Results</h4>
            <div className="clear"><span>Clear all</span></div>
            <div className="location-header"><span>Location</span></div>
            <div className="location-field"><input value="San Diego, CA" /></div>
            <div className="wrap">
                <label htmlFor="rangebar" class="proximity">Within 50-250 miles</label>
                <input
                    type="range"
                    class="form-range"
                    min="0"
                    max="250"
                    step="50"
                    value={rangebar}
                    onChange={(e) => onChangeHandler(e)}
                    id="rangebar"
                />
                <div className="track">
                    <div className="track-inner"></div>
                    <div id="selectValue">{inputRange}</div>
                </div>
            </div>
            <div className="payment">
                <PaymentOptions/>
            </div>
            <div className="showmorefilter"><span>Show more filters</span></div>
        </>
    );
};

export default AssessmentFilter;
