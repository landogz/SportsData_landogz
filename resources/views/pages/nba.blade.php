@extends('layouts.default')
@section('content')
    <style data-tag="reset-style-sheet">
      html {  line-height: 1.15;}body {  margin: 0;}* {  box-sizing: border-box;  border-width: 0;  border-style: solid;}p,li,ul,pre,div,h1,h2,h3,h4,h5,h6,figure,blockquote,figcaption {  margin: 0;  padding: 0;}button {  background-color: transparent;}button,input,optgroup,select,textarea {  font-family: inherit;  font-size: 100%;  line-height: 1.15;  margin: 0;}button,select {  text-transform: none;}button,[type="button"],[type="reset"],[type="submit"] {  -webkit-appearance: button;}button::-moz-focus-inner,[type="button"]::-moz-focus-inner,[type="reset"]::-moz-focus-inner,[type="submit"]::-moz-focus-inner {  border-style: none;  padding: 0;}button:-moz-focus,[type="button"]:-moz-focus,[type="reset"]:-moz-focus,[type="submit"]:-moz-focus {  outline: 1px dotted ButtonText;}a {  color: inherit;  text-decoration: inherit;}input {  padding: 2px 4px;}img {  display: block;}html { scroll-behavior: smooth  }
    </style>
    <style data-tag="default-style-sheet">
      html {
        font-size: 16px;
  font-family: "Poppins", sans-serif;
      }

      body {
        font-weight: 400;
        font-style:normal;
        text-decoration: none;
        text-transform: none;
        letter-spacing: normal;
        line-height: 1.15;
        color: var(--dl-color-gray-black);
        background-color: var(--dl-color-gray-white);

      }

  .nba-container {
  width: 100%;
  display: flex;
  overflow: auto;
  margin: 30px auto;
  align-items: flex-start;
  flex-direction: column;
  justify-content: flex-start;
  max-width: 1600px;
}
.nba-container01 {
  flex: 0 0 auto;
  width: 100%;
  display: flex;
  padding: 20px;
  align-items: flex-start;
  border-color: var(--dl-color-gray-black);
  border-width: 2px;
  border-radius: 30px;
  flex-direction: column;
}
.nba-container02 {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  border-color: var(--dl-color-gray-black);
  border-width: 1px;
  border-radius: var(--dl-radius-radius-radius4);
  justify-content: flex-start;
  border-top-width: 0px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 0px;
  border-top-left-radius: 30px;
  border-top-right-radius: 30px;
  border-bottom-left-radius: 30px;
  border-bottom-right-radius: 30px;
}
.nba-container03 {
  flex: 0 0 auto;
  width: 25%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}
.nba-text {
  font-size: 28px;
  font-style: normal;
  text-align: center;
  font-weight: 700;
}
.nba-container04 {
  flex: 0 0 auto;
  width: 50%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}
.nba-image {
  width: 461px;
  height: 192px;
  object-fit: contain;
}
.nba-container05 {
  flex: 0 0 auto;
  width: 25%;
  height: 100%;
  display: flex;
  align-items: flex-start;
}
.nba-text009 {
  font-size: 28px;
  font-style: normal;
  text-align: center;
  font-weight: 700;
}
.nba-container06 {
  flex: 0 0 auto;
  width: 100%;
  display: flex;
  align-items: flex-start;
  flex-direction: column;
}
.nba-container07 {
  width: 100%;
  height: 50px;
  display: flex;
  align-self: center;
  margin-top: 30px;
  align-items: center;
  border-color: var(--dl-color-gray-black);
  border-width: 2px;
  border-radius: 0px;
  justify-content: center;
  background-color: #f28500;
  border-left-width: 0px;
  border-right-width: 0px;
}
.nba-container08 {
  flex: 0 0 auto;
  width: 7.78%;
  height: auto;
  display: flex;
  align-items: center;
  flex-direction: column;
  justify-content: center;
}
.nba-text018 {
  color: rgb(255, 255, 255);
  width: 100%;
  font-size: 18px;
  text-align: center;
}
.nba-container09 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.nba-text019 {
  color: rgb(255, 255, 255);
  width: 100%;
  font-size: 18px;
  text-align: center;
}
.nba-container10 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.nba-text020 {
  color: rgb(255, 255, 255);
  width: 100%;
  font-size: 18px;
  text-align: center;
}
.nba-container11 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.nba-text025 {
  color: rgb(255, 255, 255);
  width: 100%;
  font-size: 18px;
  text-align: center;
}
.nba-container12 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.nba-text030 {
  color: rgb(255, 255, 255);
  width: 100%;
  font-size: 18px;
  text-align: center;
}
.nba-container13 {
  flex: 0 0 auto;
  width: 30%;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.nba-text031 {
  color: rgb(255, 255, 255);
  width: 100%;
  font-size: 22px;
  text-align: center;
}
.nba-container14 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.nba-text032 {
  color: rgb(255, 255, 255);
  width: 100%;
  font-size: 18px;
  text-align: center;
}
.nba-container15 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.nba-text033 {
  color: rgb(255, 255, 255);
  width: 100%;
  font-size: 18px;
  text-align: center;
}
.nba-container16 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.nba-text038 {
  color: rgb(255, 255, 255);
  width: 100%;
  font-size: 18px;
  text-align: center;
}
.nba-container17 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.nba-text043 {
  color: rgb(255, 255, 255);
  width: 100%;
  font-size: 18px;
  text-align: center;
}
.nba-container18 {
  width: 100%;
  height: 70px;
  display: flex;
  align-self: center;
  margin-top: 20px;
  align-items: center;
  border-radius: 0px;
  margin-bottom: 20px;
  justify-content: center;
}
.nba-container19 {
  flex: 0 0 auto;
  width: 7.78%;
  height: auto;
  display: flex;
  align-items: center;
  flex-direction: column;
}
.nba-image1 {
  width: 80px;
  height: 80px;
  object-fit: cover;
}
.nba-container20 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text044 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container21 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text045 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container22 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text048 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container23 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text051 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container24 {
  flex: 0 0 auto;
  width: 30%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text052 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 22px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container25 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text053 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container26 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text054 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container27 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text057 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container28 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text060 {
  color: rgb(0, 0, 0);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container29 {
  width: 100%;
  height: 70px;
  display: flex;
  align-self: center;
  margin-top: 20px;
  align-items: center;
  border-radius: 0px;
  margin-bottom: 20px;
  justify-content: center;
}
.nba-container30 {
  flex: 0 0 auto;
  width: 7.78%;
  height: auto;
  display: flex;
  align-items: center;
  flex-direction: column;
}
.nba-image2 {
  width: 80px;
  height: 80px;
  object-fit: cover;
}
.nba-container31 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text061 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container32 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text062 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container33 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text065 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container34 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text068 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container35 {
  flex: 0 0 auto;
  width: 30%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text069 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 22px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container36 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text070 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container37 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text071 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container38 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text074 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container39 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text077 {
  color: rgb(0, 0, 0);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container40 {
  width: 100%;
  height: 70px;
  display: flex;
  align-self: center;
  margin-top: 20px;
  align-items: center;
  border-radius: 0px;
  margin-bottom: 20px;
  justify-content: center;
}
.nba-container41 {
  flex: 0 0 auto;
  width: 7.78%;
  height: auto;
  display: flex;
  align-items: center;
  flex-direction: column;
}
.nba-image3 {
  width: 80px;
  height: 80px;
  object-fit: cover;
}
.nba-container42 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text078 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container43 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text079 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container44 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text082 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container45 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text085 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container46 {
  flex: 0 0 auto;
  width: 30%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text086 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 22px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container47 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text087 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container48 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text088 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container49 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text091 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container50 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text094 {
  color: rgb(0, 0, 0);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container51 {
  width: 100%;
  height: 70px;
  display: flex;
  align-self: center;
  margin-top: 20px;
  align-items: center;
  border-radius: 0px;
  margin-bottom: 20px;
  justify-content: center;
}
.nba-container52 {
  flex: 0 0 auto;
  width: 7.78%;
  height: auto;
  display: flex;
  align-items: center;
  flex-direction: column;
}
.nba-image4 {
  width: 80px;
  height: 80px;
  object-fit: cover;
}
.nba-container53 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text095 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container54 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text096 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container55 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text099 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container56 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text102 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container57 {
  flex: 0 0 auto;
  width: 30%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text103 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 22px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container58 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text104 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container59 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text105 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container60 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text108 {
  color: rgb(4, 4, 4);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container61 {
  flex: 0 0 auto;
  width: 7.78%;
  height: 60px;
  display: flex;
  align-items: center;
  padding-top: 20px;
  border-color: #ff4400;
  border-width: 1px;
  padding-bottom: 20px;
  justify-content: center;
  border-top-width: 2px;
  border-left-width: 0px;
  border-right-width: 0px;
  border-bottom-width: 2px;
}
.nba-text111 {
  color: rgb(0, 0, 0);
  width: 100%;
  font-size: 18px;
  margin-top: 10px;
  text-align: center;
  margin-bottom: 10px;
}
.nba-container62 {
  flex: 0 0 auto;
  width: 100%;
  height: 50px;
  display: flex;
  align-items: flex-start;
}
.nba-container63 {
  flex: 0 0 auto;
  width: 50%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: flex-start;
}
.nba-text112 {
  font-size: 18px;
  font-style: normal;
  font-weight: 700;
}
.nba-container64 {
  flex: 0 0 auto;
  width: 50%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: flex-end;
}
.nba-text113 {
  font-size: 18px;
  font-style: normal;
  font-weight: 700;
}
@media(max-width: 991px) {
  .nba-container02 {
    height: 192px;
  }
  .nba-text {
    font-size: 22px;
  }
  .nba-image {
    width: 80%;
    height: 80%;
  }
  .nba-container05 {
    align-items: center;
    justify-content: center;
  }
  .nba-text009 {
    font-size: 22px;
  }
  .nba-text060 {
    font-size: 18px;
  }
  .nba-text077 {
    font-size: 18px;
  }
  .nba-text094 {
    font-size: 18px;
  }
  .nba-text111 {
    font-size: 18px;
  }
  .nba-text112 {
    font-size: 16px;
  }
  .nba-text113 {
    font-size: 16px;
  }
}
@media(max-width: 767px) {
  .nba-text {
    font-size: 18px;
  }
  .nba-image {
    width: 307px;
    height: 148px;
  }
  .nba-text009 {
    font-size: 18px;
  }
  .nba-image1 {
    width: 70px;
    height: 70px;
  }
  .nba-text052 {
    font-size: 20px;
  }
  .nba-image2 {
    width: 70px;
    height: 70px;
  }
  .nba-text069 {
    font-size: 20px;
  }
  .nba-image3 {
    width: 70px;
    height: 70px;
  }
  .nba-text086 {
    font-size: 20px;
  }
  .nba-image4 {
    width: 70px;
    height: 70px;
  }
  .nba-text103 {
    font-size: 20px;
  }
  .nba-text112 {
    font-size: 13px;
  }
  .nba-text113 {
    font-size: 13px;
  }
}
@media(max-width: 479px) {
  .nba-container01 {
    padding: 10px;
  }
  .nba-text {
    font-size: 15px;
  }
  .nba-image {
    width: 80%;
    height: 80%;
    object-fit: contain;
  }
  .nba-text009 {
    font-size: 15px;
  }
  .nba-text018 {
    font-size: 12px;
  }
  .nba-text019 {
    font-size: 12px;
  }
  .nba-text020 {
    font-size: 12px;
  }
  .nba-text025 {
    font-size: 12px;
  }
  .nba-text030 {
    font-size: 12px;
  }
  .nba-text031 {
    font-size: 12px;
  }
  .nba-text032 {
    font-size: 12px;
  }
  .nba-text033 {
    font-size: 12px;
  }
  .nba-text038 {
    font-size: 12px;
  }
  .nba-text043 {
    font-size: 12px;
  }
  .nba-image1 {
    width: 40px;
    height: 40px;
  }
  .nba-text044 {
    font-size: 12px;
  }
  .nba-text045 {
    font-size: 12px;
  }
  .nba-text048 {
    font-size: 12px;
  }
  .nba-text051 {
    font-size: 12px;
  }
  .nba-text052 {
    font-size: 12px;
  }
  .nba-text053 {
    font-size: 12px;
  }
  .nba-text054 {
    font-size: 12px;
  }
  .nba-text057 {
    font-size: 12px;
  }
  .nba-text060 {
    font-size: 12px;
  }
  .nba-image2 {
    width: 40px;
    height: 40px;
  }
  .nba-text061 {
    font-size: 12px;
  }
  .nba-text062 {
    font-size: 12px;
  }
  .nba-text065 {
    font-size: 12px;
  }
  .nba-text068 {
    font-size: 12px;
  }
  .nba-text069 {
    font-size: 12px;
  }
  .nba-text070 {
    font-size: 12px;
  }
  .nba-text071 {
    font-size: 12px;
  }
  .nba-text074 {
    font-size: 12px;
  }
  .nba-text077 {
    font-size: 12px;
  }
  .nba-image3 {
    width: 40px;
    height: 40px;
  }
  .nba-text078 {
    font-size: 12px;
  }
  .nba-text079 {
    font-size: 12px;
  }
  .nba-text082 {
    font-size: 12px;
  }
  .nba-text085 {
    font-size: 12px;
  }
  .nba-text086 {
    font-size: 12px;
  }
  .nba-text087 {
    font-size: 12px;
  }
  .nba-text088 {
    font-size: 12px;
  }
  .nba-text091 {
    font-size: 12px;
  }
  .nba-text094 {
    font-size: 12px;
  }
  .nba-image4 {
    width: 40px;
    height: 40px;
  }
  .nba-text095 {
    font-size: 12px;
  }
  .nba-text096 {
    font-size: 12px;
  }
  .nba-text099 {
    font-size: 12px;
  }
  .nba-text102 {
    font-size: 12px;
  }
  .nba-text103 {
    font-size: 12px;
  }
  .nba-text104 {
    font-size: 12px;
  }
  .nba-text105 {
    font-size: 12px;
  }
  .nba-text108 {
    font-size: 12px;
  }
  .nba-text111 {
    font-size: 12px;
  }
  .nba-text112 {
    font-size: 10px;
  }
  .nba-text113 {
    font-size: 10px;
  }
}

    </style>
    <link
      rel="stylesheet"
      href="https://unpkg.com/animate.css@4.1.1/animate.css"
    />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,700;1,400;1,500;1,700&amp;display=swap"
      data-tag="font"
    />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Heebo:wght@100;200;300;400;500;600;700;800;900&amp;display=swap"
      data-tag="font"
    />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&amp;display=swap"
      data-tag="font"
    />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&amp;display=swap"
      data-tag="font"
    />
    <link
      rel="stylesheet"
      href="https://unpkg.com/@teleporthq/teleport-custom-scripts/dist/style.css"
    />
  </head>
    <div>
      <div class="nba-container">
        <div class="nba-container01">
          <div class="nba-container02">
            <div class="nba-container03">
              <span class="nba-text">
                <span>Yesterday W-L Tally</span>
                <br>
                <br>
                <span>5-3</span>
                <br>
                <br>
                <span>+170</span>
                <br>
              </span>
            </div>
            <div class="nba-container04">
              <img alt="image" src="/img/NBA.png" class="nba-image">
            </div>
            <div class="nba-container05">
              <span class="nba-text009">
                <span>This Week W-L Tally</span>
                <br>
                <br>
                <span>11-9</span>
                <br>
                <br>
                <span>+110</span>
                <br>
              </span>
            </div>
          </div>
          <div class="nba-container06">
            <div class="nba-container07">
              <div class="nba-container08">
                <h1 class="nba-text018">Team</h1>
              </div>
              <div class="nba-container09">
                <h1 class="nba-text019">MRT</h1>
              </div>
              <div class="nba-container10">
                <h1 class="nba-text020">
                  <span>One</span>
                  <br>
                  <span>Loss</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container11">
                <h1 class="nba-text025">
                  <span>Two</span>
                  <br>
                  <span>Loss</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container12">
                <h1 class="nba-text030">Type</h1>
              </div>
              <div class="nba-container13">
                <h1 class="nba-text031">The Good</h1>
              </div>
              <div class="nba-container14">
                <h1 class="nba-text032">Line</h1>
              </div>
              <div class="nba-container15">
                <h1 class="nba-text033">
                  <span>Avg</span>
                  <br>
                  <span>Line</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container16">
                <h1 class="nba-text038">
                  <span>Avg</span>
                  <br>
                  <span>LDiff</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container17">
                <h1 class="nba-text043">YTD</h1>
              </div>
            </div>
            <div class="nba-container18">
              <div class="nba-container19">
                <img alt="image" src="https://sportsdata.com/img/nbalogo/BOS.png" class="nba-image1">
              </div>
              <div class="nba-container20">
                <h1 class="nba-text044">6-1</h1>
              </div>
              <div class="nba-container21">
                <h1 class="nba-text045">
                  <span>6-1</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container22">
                <h1 class="nba-text048">
                  <span>6-2</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container23">
                <h1 class="nba-text051">ATS</h1>
              </div>
              <div class="nba-container24">
                <h1 class="nba-text052">Road AFTER BB Road</h1>
              </div>
              <div class="nba-container25">
                <h1 class="nba-text053">-17.5</h1>
              </div>
              <div class="nba-container26">
                <h1 class="nba-text054">
                  <span>-7.4</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container27">
                <h1 class="nba-text057">
                  <span>10.8</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container28">
                <h1 class="nba-text060">6-4 | 60%</h1>
              </div>
            </div>
            <div class="nba-container29">
              <div class="nba-container30">
                <img alt="image" src="https://sportsdata.com/img/nbalogo/ATL.png" class="nba-image2">
              </div>
              <div class="nba-container31">
                <h1 class="nba-text061">5-1</h1>
              </div>
              <div class="nba-container32">
                <h1 class="nba-text062">
                  <span>5-1</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container33">
                <h1 class="nba-text065">
                  <span>6-2</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container34">
                <h1 class="nba-text068">ATS</h1>
              </div>
              <div class="nba-container35">
                <h1 class="nba-text069">Home AFTER BB Home</h1>
              </div>
              <div class="nba-container36">
                <h1 class="nba-text070">17.5</h1>
              </div>
              <div class="nba-container37">
                <h1 class="nba-text071">
                  <span>-2.3</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container38">
                <h1 class="nba-text074">
                  <span>9</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container39">
                <h1 class="nba-text077">6-5 | 55%</h1>
              </div>
            </div>
            <div class="nba-container40">
              <div class="nba-container41">
                <img alt="image" src="https://sportsdata.com/img/nbalogo/MLW.png" class="nba-image3">
              </div>
              <div class="nba-container42">
                <h1 class="nba-text078">4-0</h1>
              </div>
              <div class="nba-container43">
                <h1 class="nba-text079">
                  <span>4-1</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container44">
                <h1 class="nba-text082">
                  <span>11-2</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container45">
                <h1 class="nba-text085">ATS</h1>
              </div>
              <div class="nba-container46">
                <h1 class="nba-text086">OFF Fav vs OFF Dog</h1>
              </div>
              <div class="nba-container47">
                <h1 class="nba-text087">-2</h1>
              </div>
              <div class="nba-container48">
                <h1 class="nba-text088">
                  <span>-6.5</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container49">
                <h1 class="nba-text091">
                  <span>11.8</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container50">
                <h1 class="nba-text094">14-17 | 45%</h1>
              </div>
            </div>
            <div class="nba-container51">
              <div class="nba-container52">
                <img alt="image" src="https://sportsdata.com/img/nbalogo/DWA.png" class="nba-image4">
              </div>
              <div class="nba-container53">
                <h1 class="nba-text095">4-0</h1>
              </div>
              <div class="nba-container54">
                <h1 class="nba-text096">
                  <span>7-1</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container55">
                <h1 class="nba-text099">
                  <span>11-2</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container56">
                <h1 class="nba-text102">ATS</h1>
              </div>
              <div class="nba-container57">
                <h1 class="nba-text103">OFF SU Loss</h1>
              </div>
              <div class="nba-container58">
                <h1 class="nba-text104">2</h1>
              </div>
              <div class="nba-container59">
                <h1 class="nba-text105">
                  <span>-4.3</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container60">
                <h1 class="nba-text108">
                  <span>16</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container61">
                <h1 class="nba-text111">18-9 | 67%</h1>
              </div>
            </div>
          </div>
          <div class="nba-container06">
            <div class="nba-container07">
              <div class="nba-container08">
                <h1 class="nba-text018">Team</h1>
              </div>
              <div class="nba-container09">
                <h1 class="nba-text019">MRT</h1>
              </div>
              <div class="nba-container10">
                <h1 class="nba-text020">
                  <span>One</span>
                  <br>
                  <span>Loss</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container11">
                <h1 class="nba-text025">
                  <span>Two</span>
                  <br>
                  <span>Loss</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container12">
                <h1 class="nba-text030">Type</h1>
              </div>
              <div class="nba-container13">
                <h1 class="nba-text031">The Bad</h1>
              </div>
              <div class="nba-container14">
                <h1 class="nba-text032">Line</h1>
              </div>
              <div class="nba-container15">
                <h1 class="nba-text033">
                  <span>Avg</span>
                  <br>
                  <span>Line</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container16">
                <h1 class="nba-text038">
                  <span>Avg</span>
                  <br>
                  <span>LDiff</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container17">
                <h1 class="nba-text043">YTD</h1>
              </div>
            </div>
            <div class="nba-container18">
              <div class="nba-container19">
                <img alt="image" src="https://sportsdata.com/img/nbalogo/BOS.png" class="nba-image1">
              </div>
              <div class="nba-container20">
                <h1 class="nba-text044">6-1</h1>
              </div>
              <div class="nba-container21">
                <h1 class="nba-text045">
                  <span>6-1</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container22">
                <h1 class="nba-text048">
                  <span>6-2</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container23">
                <h1 class="nba-text051">ATS</h1>
              </div>
              <div class="nba-container24">
                <h1 class="nba-text052">Road AFTER BB Road</h1>
              </div>
              <div class="nba-container25">
                <h1 class="nba-text053">-17.5</h1>
              </div>
              <div class="nba-container26">
                <h1 class="nba-text054">
                  <span>-7.4</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container27">
                <h1 class="nba-text057">
                  <span>10.8</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container28">
                <h1 class="nba-text060">6-4 | 60%</h1>
              </div>
            </div>
            <div class="nba-container29">
              <div class="nba-container30">
                <img alt="image" src="https://sportsdata.com/img/nbalogo/ATL.png" class="nba-image2">
              </div>
              <div class="nba-container31">
                <h1 class="nba-text061">5-1</h1>
              </div>
              <div class="nba-container32">
                <h1 class="nba-text062">
                  <span>5-1</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container33">
                <h1 class="nba-text065">
                  <span>6-2</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container34">
                <h1 class="nba-text068">ATS</h1>
              </div>
              <div class="nba-container35">
                <h1 class="nba-text069">Home AFTER BB Home</h1>
              </div>
              <div class="nba-container36">
                <h1 class="nba-text070">17.5</h1>
              </div>
              <div class="nba-container37">
                <h1 class="nba-text071">
                  <span>-2.3</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container38">
                <h1 class="nba-text074">
                  <span>9</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container39">
                <h1 class="nba-text077">6-5 | 55%</h1>
              </div>
            </div>
            <div class="nba-container40">
              <div class="nba-container41">
                <img alt="image" src="https://sportsdata.com/img/nbalogo/MLW.png" class="nba-image3">
              </div>
              <div class="nba-container42">
                <h1 class="nba-text078">4-0</h1>
              </div>
              <div class="nba-container43">
                <h1 class="nba-text079">
                  <span>4-1</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container44">
                <h1 class="nba-text082">
                  <span>11-2</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container45">
                <h1 class="nba-text085">ATS</h1>
              </div>
              <div class="nba-container46">
                <h1 class="nba-text086">OFF Fav vs OFF Dog</h1>
              </div>
              <div class="nba-container47">
                <h1 class="nba-text087">-2</h1>
              </div>
              <div class="nba-container48">
                <h1 class="nba-text088">
                  <span>-6.5</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container49">
                <h1 class="nba-text091">
                  <span>11.8</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container50">
                <h1 class="nba-text094">14-17 | 45%</h1>
              </div>
            </div>
            
          </div><div class="nba-container06">
            <div class="nba-container07">
              <div class="nba-container08">
                <h1 class="nba-text018">Team</h1>
              </div>
              <div class="nba-container09">
                <h1 class="nba-text019">MRT</h1>
              </div>
              <div class="nba-container10">
                <h1 class="nba-text020">
                  <span>One</span>
                  <br>
                  <span>Loss</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container11">
                <h1 class="nba-text025">
                  <span>Two</span>
                  <br>
                  <span>Loss</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container12">
                <h1 class="nba-text030">Type</h1>
              </div>
              <div class="nba-container13">
                <h1 class="nba-text031">The Ugly</h1>
              </div>
              <div class="nba-container14">
                <h1 class="nba-text032">Line</h1>
              </div>
              <div class="nba-container15">
                <h1 class="nba-text033">
                  <span>Avg</span>
                  <br>
                  <span>Line</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container16">
                <h1 class="nba-text038">
                  <span>Avg</span>
                  <br>
                  <span>LDiff</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container17">
                <h1 class="nba-text043">YTD</h1>
              </div>
            </div>
            
            <div class="nba-container29">
              <div class="nba-container30">
                <img alt="image" src="https://sportsdata.com/img/nbalogo/ATL.png" class="nba-image2">
              </div>
              <div class="nba-container31">
                <h1 class="nba-text061">5-1</h1>
              </div>
              <div class="nba-container32">
                <h1 class="nba-text062">
                  <span>5-1</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container33">
                <h1 class="nba-text065">
                  <span>6-2</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container34">
                <h1 class="nba-text068">ATS</h1>
              </div>
              <div class="nba-container35">
                <h1 class="nba-text069">Home AFTER BB Home</h1>
              </div>
              <div class="nba-container36">
                <h1 class="nba-text070">17.5</h1>
              </div>
              <div class="nba-container37">
                <h1 class="nba-text071">
                  <span>-2.3</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container38">
                <h1 class="nba-text074">
                  <span>9</span>
                  <br>
                </h1>
              </div>
              <div class="nba-container39">
                <h1 class="nba-text077">6-5 | 55%</h1>
              </div>
            </div>
            
            
          </div><div class="nba-container62">
            <div class="nba-container63">
              <span class="nba-text112">
                SPORTSDATA.com * NBA The Good * The Bad * The Ugly
              </span>
            </div>
            <div class="nba-container64">
              <span class="nba-text113">NBA Season YTD Tendencies * 2023</span>
            </div>
          </div>
        </div>
      </div>
    </div>

@endsection