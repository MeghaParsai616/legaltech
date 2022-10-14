import React from "react";
import "./Textbox.scss";

export const Textbox = ({ label, onChange, value }) => {
  return (
    <div className="textbox">
      {value ? <label>{label}</label> : null}
      <input
        type="text"
        placeholder={label}
        value={value}
        onChange={onChange}
      />
    </div>
  );
};

