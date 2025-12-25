<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>livesearch</title>
</head>
<body>
    
<div id="app">
  <div class="container__page">
    <div class="container__search">
      <!-- <h1>All Ailment and Treatment</h1> -->
      <!-- search input -->
      <div class="search__input">
        <span class="material-symbols-outlined"></span>
        <input id="search-input" type="text" placeholder="Search for ailment Here" />
      </div>
      <!-- tags -->
      <div id="search-result" class="tags"></div>
    </div>
  </div>
  <footer>
    <span class="material-symbols-outlined">
     
    </span>
    
  </footer>
</div>

<script>
const data = [
  { name: "asthma", symptoms: "Wheezing, shortness of breath, chest tightness, coughing", treatment: "Use an inhaler, sit upright, stay calm, seek medical help if severe" },
  { name: "bronchitis", symptoms: "Cough with mucus, fatigue, chest discomfort", treatment: "Rest, fluids, humidifier, seek medical care if persistent" },
  { name: "chickenpox", symptoms: "Itchy rash, fever, fatigue", treatment: "Calamine lotion, antihistamines, rest" },
  { name: "dengue", symptoms: "High fever, severe headache, joint pain", treatment: "Pain relievers, hydration, medical supervision" },
  { name: "ear infection", symptoms: "Ear pain, trouble hearing, fluid drainage", treatment: "Pain relievers, warm compress, seek antibiotics if needed" },
  { name: "flu", symptoms: "Cough, fever, sore throat, fatigue", treatment: "Rest, fluids, antiviral drugs" },
  { name: "gastritis", symptoms: "Stomach pain, nausea, bloating, vomiting", treatment: "Antacids, avoid spicy food, stay hydrated" },
  { name: "hypertension", symptoms: "Often none, but may include headaches, dizziness, nosebleeds", treatment: "Lifestyle changes, blood pressure medications" },
  { name: "influenza", symptoms: "Fever, chills, muscle aches, cough", treatment: "Rest, hydration, antiviral drugs if prescribed" },
  { name: "jaundice", symptoms: "Yellowing of skin and eyes, dark urine, fatigue", treatment: "Hydration, avoid alcohol, seek medical diagnosis" },
  { name: "kidney stones", symptoms: "Severe pain in lower back, painful urination, nausea", treatment: "Drink water, pain relievers, seek medical help" },
  { name: "leukemia", symptoms: "Fatigue, frequent infections, easy bruising", treatment: "Chemotherapy, radiation, medical supervision" },
  { name: "malaria", symptoms: "Fever, chills, sweating, headache", treatment: "Antimalarial medication, rest, hydration" },
  { name: "measles", symptoms: "Fever, runny nose, cough, red eyes, rash", treatment: "Supportive care, fever reducers, hydration" },
  { name: "norovirus", symptoms: "Nausea, vomiting, diarrhea, stomach cramps", treatment: "Hydration, rest, electrolyte replacement" },
  { name: "obesity", symptoms: "Excessive weight gain, fatigue, breathlessness", treatment: "Healthy diet, exercise, medical support if needed" },
  { name: "pneumonia", symptoms: "Cough, fever, difficulty breathing, chest pain", treatment: "Antibiotics if bacterial, supportive care if viral" },
  { name: "quinsy (peritonsillar abscess)", symptoms: "Severe sore throat, difficulty swallowing, fever", treatment: "Antibiotics, drainage procedure, medical help" },
  { name: "rabies", symptoms: "Fever, tingling at bite site, confusion, aggression", treatment: "Seek immediate vaccination and medical attention" },
  { name: "sinusitis", symptoms: "Facial pain, nasal congestion, headache", treatment: "Steam inhalation, hydration, nasal spray if needed" },
  { name: "tuberculosis", symptoms: "Persistent cough, weight loss, night sweats, fever", treatment: "Antibiotic treatment for at least 6 months" },
  { name: "ulcer", symptoms: "Burning stomach pain, nausea, bloating", treatment: "Antacids, avoid spicy food, medical treatment if severe" },
  { name: "varicella (chickenpox)", symptoms: "Itchy rash, fever, fatigue", treatment: "Calamine lotion, antihistamines, rest" },
  { name: "whooping cough", symptoms: "Severe coughing fits, difficulty breathing, vomiting after cough", treatment: "Antibiotics, hydration, cough management" },
  { name: "x-linked agammaglobulinemia", symptoms: "Frequent infections, delayed immune response", treatment: "Immunoglobulin therapy, medical monitoring" },
  { name: "yellow fever", symptoms: "Fever, chills, nausea, liver damage symptoms", treatment: "Supportive care, vaccination for prevention" },
  { name: "zika virus", symptoms: "Mild fever, rash, joint pain, red eyes", treatment: "Rest, hydration, pain relievers" },
  { name: "arthritis", symptoms: "Joint pain, stiffness, swelling, reduced range of motion", treatment: "Pain relievers, physical therapy, anti-inflammatory drugs" },
  { name: "cancer", symptoms: "Unexplained weight loss, fatigue, lumps, persistent pain", treatment: "Chemotherapy, radiation, surgery, immunotherapy" },
  { name: "diabetes", symptoms: "Increased thirst, frequent urination, fatigue, blurred vision", treatment: "Insulin therapy, diet control, regular exercise" },
  { name: "epilepsy", symptoms: "Seizures, temporary confusion, staring spells", treatment: "Antiseizure medications, lifestyle adjustments, medical supervision" },
  { name: "fibromyalgia", symptoms: "Widespread pain, fatigue, sleep disturbances", treatment: "Pain relievers, physical therapy, stress management" },
  { name: "glaucoma", symptoms: "Vision loss, eye pain, blurred vision", treatment: "Eye drops, laser treatment, surgery if necessary" },
  { name: "hemophilia", symptoms: "Excessive bleeding, easy bruising, joint pain", treatment: "Replacement therapy, clotting factor concentrates" },
  { name: "irritable bowel syndrome (IBS)", symptoms: "Abdominal pain, bloating, diarrhea or constipation", treatment: "Diet changes, stress management, medications" },
  { name: "lupus", symptoms: "Fatigue, joint pain, rash, fever", treatment: "Anti-inflammatory drugs, immunosuppressants, lifestyle changes" },
  { name: "meningitis", symptoms: "Fever, headache, stiff neck, sensitivity to light", treatment: "Antibiotics, antiviral drugs, supportive care" },
  { name: "osteoporosis", symptoms: "Bone fractures, back pain, loss of height", treatment: "Calcium supplements, vitamin D, bone-strengthening medications" },
  { name: "psoriasis", symptoms: "Red patches, silvery scales, itching", treatment: "Topical treatments, light therapy, systemic medications" },
  { name: "scurvy", symptoms: "Fatigue, gum disease, easy bruising", treatment: "Vitamin C supplements, diet rich in fruits and vegetables" },
  { name: "thyroid disorders", symptoms: "Weight changes, fatigue, mood swings, hair loss", treatment: "Hormone therapy, medications, lifestyle adjustments" }
];

// Rest of the code remains the same...

const searchInput = document.getElementById("search-input");
const searchResult = document.getElementById("search-result");
const clearButton = document.createElement("button");
clearButton.innerHTML = "Clear";
clearButton.classList.add("clear-button");
clearButton.style.display = "none";
document.querySelector(".container__search").appendChild(clearButton);

let searchTerm = "";

const showList = () => {
  searchResult.innerHTML = "";
  
  if (searchTerm.trim() === "") {
    searchResult.style.display = "none";
    clearButton.style.display = "none";
    return;
  }
  
  searchResult.style.display = "block";
  clearButton.style.display = "inline-block";
  clearButton.style.color = "red";
  clearButton.style.padding = "10px";
  
  const filteredData = data.filter((item) => item.name.toLowerCase().includes(searchTerm));
  
  if (filteredData.length === 0) {
    const noResultMessage = document.createElement("p");
    noResultMessage.innerHTML = "No results found";
    noResultMessage.classList.add("no-result");
    searchResult.appendChild(noResultMessage);
  } else {
    filteredData.forEach((item) => {
      const container = document.createElement("div");
      container.classList.add("result-item");
      
      const title = document.createElement("h3");
      title.innerHTML = item.name;
      container.appendChild(title);
      
    //   const description = document.createElement("p");
    //   description.innerHTML = `<strong>Description:</strong> ${item.description}`;
    //   container.appendChild(description);
      
    //   const causes = document.createElement("p");
    //   causes.innerHTML = `<strong>Causes:</strong> ${item.causes}`;
    //   container.appendChild(causes);
      
      const symptoms = document.createElement("p");
      symptoms.innerHTML = `<strong>Symptoms:</strong> ${item.symptoms}`;
      container.appendChild(symptoms);
      
      const treatment = document.createElement("p");
      treatment.innerHTML = `<strong>First Aid Treatment:</strong> ${item.treatment}`;
      container.appendChild(treatment);
      
      searchResult.appendChild(container);
    });
  }
};

searchResult.style.display = "none";

searchInput.addEventListener("input", (event) => {
  searchTerm = event.target.value.toLowerCase();
  showList();
});

clearButton.addEventListener("click", () => {
  searchInput.value = "";
  searchTerm = "";
  showList();
});
</script>
<style>
    * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}
#app {
  font-family: "Poppins", sans-serif;
  /* font-family: 'Merriweather', serif; */
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

container__page {
  width: 100%;
  height: 10vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background:rgb(247, 248, 250);
  margin-top:-6vh;
}
container__search {
  background: #161c27;
  width: 90%;
  max-width: 750px;
  border: clamp(0.25rem, -0.0291rem + 1.3953vw, 0.625rem) solid #242c3d;
  border-radius: clamp(0.625rem, -0.0727rem + 3.4884vw, 1.5625rem);
  padding: clamp(0.9375rem, -1.1555rem + 10.4651vw, 3.75rem);
}

h5 {
  color: #7a90bb;
  font-size: clamp(0.75rem, 0.657rem + 0.4651vw, 0.875rem);
  font-weight: 400;
}

h1 {
  margin-top: clamp(0rem, -0.4651rem + 2.3256vw, 0.625rem);
  margin-bottom: clamp(0.625rem, -0.3052rem + 4.6512vw, 1.875rem);
  color: #9ab7ef;
  font-size: clamp(1.125rem, 0.7529rem + 1.8605vw, 1.625rem);
  font-family: "Merriweather", serif;
}

.search__input {
  position: relative;
  margin-top
}
.search__input > span {
  position: absolute;
  top: 50%;
  left: clamp(0.3125rem, -0.3852rem + 3.4884vw, 1.25rem);
  transform: translateY(-50%);
  color: #7a90bb;
  font-size: clamp(1.25rem, 0.9709rem + 1.3953vw, 1.625rem);
}
.search__input > input {
  width: 100%;
  height: clamp(2.5rem, 1.5698rem + 4.6512vw, 3.75rem);
  background: rgb(2, 58, 68);
  border: 2px solid white ;
  padding-left: clamp(1.875rem, 0.7122rem + 5.814vw, 3.4375rem);
  font-size: clamp(0.75rem, 0.657rem + 0.4651vw, 0.875rem);
  color:rgb(250, 248, 248);
  border-radius: 5px;
  margin-top:15vh;
}
.search__input > input:focus {
  outline: 1px solid #9ab7ef;
}
::placeholder {
  color:rgb(238, 240, 243);
}

.tags {
  margin-top: clamp(0.625rem, -0.3052rem + 4.6512vw, 1.875rem);
  min-height: 118px;
}

.tag {
  display: inline-block;
  padding: clamp(0.3125rem, 0.173rem + 0.6977vw, 0.5rem)
    clamp(0.5rem, 0.1744rem + 1.6279vw, 0.9375rem);
  background: #142037;
  border-radius: 25px;
  color: #7a90bb;
  font-size: 0.75rem;
  margin: 5px 5px 0 0;
  cursor: pointer;
  transition: all ease-in-out 0.3s;
}
.tag:hover {
  background: #92b6ff;
  color:rgb(228, 231, 238);
}

/* footer */
footer {
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
  bottom: 20px;
  display: flex;
  font-size: 0.875em;
  font-weight: 200;
}
footer a {
  margin-left: 5px;
  color: #fff;
}
footer span {
  font-size: 1.3rem !important;
  color: #fff;
}

.container__search {
  position: relative; /* Ensure the container is the reference for absolute positioning */
  width: 100%; /* Adjust as needed */
  max-width: 600px; /* Adjust as needed */
  margin: 0 auto; /* Center the container */
}

.clear-button {
  position: absolute;
  top: 90px; /* Adjust distance from the top */
  right: 10px; /* Adjust distance from the right */
  background-color: #000;
  border: none;
  color: red;
  cursor: pointer;
  font-size: 16px;
  padding: 5px 10px;
  text-decoration:none;
  border-radius:5px;
  
}
a:{
    text-decoration:none;
}

.clear-button:hover {
  text-decoration: none;
}
body{
    color:#000;
}
.result-item h3 {
  color: red;
  margin-bottom: 10px;
}

.result-item p {
  margin: 5px 0;
}
</style>
</body>
</html>