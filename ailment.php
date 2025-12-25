<?php
require 'db_connection.php';


// Insert data - Fixed typo in column name (ailment_name was misspelled as ailment_name)
$insertSql = "INSERT INTO ailment_tab (ailment_name, symptoms, treatment, severity) VALUES
('Fever', 'Elevated body temperature (above 100.4°F/38°C), chills, sweating, headache, muscle aches', 'Rest, drink fluids, take acetaminophen or ibuprofen to reduce fever, cool compresses', 'mild'),
('Common Cold', 'Runny nose, sore throat, cough, congestion, mild headache, sneezing', 'Rest, fluids, over-the-counter cold medicines, throat lozenges, steam inhalation', 'mild'),
('Flu (Influenza)', 'High fever, body aches, fatigue, dry cough, headache, chills', 'Rest, fluids, antiviral medications if early, pain relievers for fever/aches', 'moderate'),
('Food Poisoning', 'Nausea, vomiting, diarrhea, stomach cramps, fever', 'Stay hydrated with clear fluids, BRAT diet (bananas, rice, applesauce, toast), rest', 'moderate'),
('Minor Burns', 'Red skin, swelling, pain, possible blisters (for second-degree burns)', 'Cool with running water for 10-15 minutes, apply aloe vera or burn ointment, cover loosely', 'mild'),
('Cuts and Scrapes', 'Bleeding, pain, possible visible wound', 'Clean with soap and water, apply antibiotic ointment, cover with bandage', 'mild'),
('Sprains', 'Pain, swelling, bruising, difficulty moving joint', 'RICE method (Rest, Ice, Compression, Elevation), pain relievers', 'moderate'),
('Sunburn', 'Red, painful skin that feels warm to touch, possible blisters in severe cases', 'Cool compresses, aloe vera gel, stay hydrated, pain relievers if needed', 'mild'),
('Allergic Reactions (Mild)', 'Itchy eyes, sneezing, rash, mild swelling', 'Antihistamines, cool compresses for itching, avoid allergen', 'mild'),
('Heartburn', 'Burning sensation in chest, sour taste in mouth, discomfort after eating', 'Antacids, avoid spicy/fatty foods, don''t lie down after eating', 'mild'),
('Constipation', 'Infrequent bowel movements, hard stools, bloating, discomfort', 'Increase fiber and water intake, mild laxatives if needed, exercise', 'mild'),
('Diarrhea', 'Loose, watery stools, abdominal cramps, possible dehydration', 'Stay hydrated, BRAT diet, avoid dairy/fatty foods, consider anti-diarrheal if prolonged', 'moderate'),
('Headache', 'Pain in head, tension around temples or neck', 'Rest in dark room, hydration, pain relievers, cold compress on forehead', 'mild'),
('Migraine', 'Severe headache often with nausea, sensitivity to light/sound, visual disturbances', 'Rest in dark quiet room, migraine medications, cold compress, hydration', 'moderate'),
('Earache', 'Pain in ear, possible fluid drainage, hearing difficulty', 'Warm compress, pain relievers, avoid inserting objects in ear', 'moderate'),
('Sore Throat', 'Pain when swallowing, scratchy throat, possible swollen glands', 'Warm salt water gargle, throat lozenges, stay hydrated, pain relievers', 'mild'),
('Nosebleed', 'Bleeding from one or both nostrils', 'Sit upright, pinch nose for 10-15 minutes, lean forward slightly', 'mild'),
('Insect Bites/Stings', 'Redness, swelling, itching, pain at site', 'Remove stinger if present, clean area, apply cold compress, antihistamine for itching', 'mild'),
('Poison Ivy/Oak', 'Itchy red rash, bumps, possible blisters', 'Wash area immediately, calamine lotion, cool compresses, oral antihistamines', 'mild'),
('Motion Sickness', 'Nausea, vomiting, dizziness, sweating', 'Focus on horizon, fresh air, over-the-counter motion sickness medications', 'mild'),
('Toothache', 'Pain in tooth or jaw, sensitivity to hot/cold', 'Rinse with warm salt water, floss to remove trapped food, pain relievers, see dentist', 'moderate'),
('UTI (Urinary Tract Infection)', 'Burning during urination, frequent urges, cloudy urine', 'Drink plenty of water, cranberry juice, see doctor if symptoms persist', 'moderate'),
('Asthma Attack (Mild)', 'Wheezing, shortness of breath, chest tightness', 'Use prescribed inhaler, sit upright, slow deep breaths, seek help if severe', 'moderate'),
('Dehydration', 'Dry mouth, fatigue, dizziness, dark urine', 'Drink fluids with electrolytes, rest in cool place', 'moderate'),
('Heat Exhaustion', 'Heavy sweating, weakness, nausea, dizziness', 'Move to cool place, hydrate with electrolytes, cool compresses', 'moderate'),
('Hypothermia (Mild)', 'Shivering, cold skin, confusion, slurred speech', 'Move to warm place, remove wet clothing, warm drinks (non-alcoholic), blanket', 'moderate'),
('Anxiety Attack', 'Rapid heartbeat, sweating, trembling, shortness of breath', 'Deep breathing exercises, focus on calming thoughts, remove from stressful situation', 'moderate')";

if (mysqli_query($con, $insertSql)) {
    echo "Data inserted successfully";
} else {
    echo "Error inserting data: " . mysqli_error($con);
}

mysqli_close($con);
?>