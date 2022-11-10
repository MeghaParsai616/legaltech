import React from "react";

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

