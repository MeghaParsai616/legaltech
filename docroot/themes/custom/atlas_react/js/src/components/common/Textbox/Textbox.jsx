import React from "react";

export const Textbox = ({ label, onChange, value, maxLength }) => {
  return (
    <div className="textbox">
      {value ? <label>{label}</label> : null}
      <input
        type="text"
        placeholder={label}
        value={value}
        onChange={onChange}
        maxLength={maxLength}
        className={value && "input_with_label"}
      />
    </div>
  );
};
