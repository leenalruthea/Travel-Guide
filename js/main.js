
// --- Home & Account Interactions ---

// Slider next/previous logic (wrap-around idea) adapted from W3Schools:
// https://www.w3schools.com/howto/howto_js_slideshow.asp
// Changes: slides are stored in an array of objects and the page text is updated from it. 

let currentIndex = 0;
const slides = [
        {
            location: "AlUla",
            description: "Home to Hegra, Saudi Arabia's first UNESCO World Heritage site. Its rock-cut tombs, carved by the Nabataeans, once stood along the ancient caravan routes.",
            image: "images/alula-sunset.jpg",
            link: "gallery.html#alula"
        },
        {
            location: "Diriyah",
            description: "At-Turaif was the first capital of the Saudi state. Its mudbrick palaces and narrow lanes show the Najdi style of building.",
            image: "images/diriyah-lights.jpg",
            link: "gallery.html#diriyah"
        },
        {
            location: "Riyadh",
            description: "Riyadh Boulevard is an entertainment district in Riyadh and one of the main venues of Riyadh Season, it hosted Boulevard World, with areas themed after different countries.",
            image: "images/Boulevard_World_in_Riyadh_(2023).jpg",
            link: "gallery.html#boulevard"
        },
        {
            location: "Al Madinah",
            description: "Built by the Prophet Muhammad ﷺ in Madinah after his migration. Today, pilgrims come to pray in his mosque, visit the Rawdah.",
            image: "images/almasjid-alnabawi.jpg",
            link: "gallery.html#prophet"
        }
    ];

// Updates the page text and the counter to match the current slide
function show(){
    const currentSlide = slides[currentIndex];
    const current = document.getElementById("current");
    const total = document.getElementById("total");
    const hlocation = document.getElementsByClassName("location");
    const description = document.getElementsByClassName("description");
    const mapCity = document.getElementsByClassName("mapCity");
    const image = document.getElementById("homeImg");
    const link = document.getElementById("discoverLink");

    hlocation[0].textContent = currentSlide.location;
    mapCity[0].textContent = currentSlide.location;
    description[0].textContent = currentSlide.description;
    image.src = currentSlide.image;
    image.alt = currentSlide.location;
    link.href = currentSlide.link;

    current.textContent = currentIndex + 1;
    total.textContent = slides.length;
}

// moves to the next slide
function nextSlide(){
    currentIndex ++;
    if (currentIndex >= slides.length) {
        currentIndex = 0;
    }
    show();
}

// moves to the previous slide
function prevSlide (){
    currentIndex --;
    if (currentIndex < 0) {
        currentIndex = slides.length - 1;
    }
    show();
}

// show();
if (document.getElementById("current")){
    show();
}


const signupPopup = document.getElementById("signupPopup");

// The popup exists in the page only when the user is not registered
if (signupPopup !== null ){
        signupPopup.showModal();
    }

// when the account button is clicked, show the popup form
function accountPopup(event){
    
    if (signupPopup !== null ){
        signupPopup.showModal();
        event.preventDefault();
    }
    // if there is an existing account, open the account page automatically
    else {
        return true; 
    }
}
// close the popup form
function closeDialog() {
    signupPopup.close();
}

// show login form and hide register form 
function showLogin() {
    document.getElementById("loginForm").style.display="block";
    document.getElementById("registerForm").style.display="none";
}

// show register form and hide login form 
function showRegister() {
    document.getElementById("loginForm").style.display="none";
    document.getElementById("registerForm").style.display="block";
}

// show only the gallery sections of users region 
function showRegion() {
    // return the querystring part of a URL
    // https://www.w3schools.com/jsref/prop_loc_search.asp
    let query = location.search;
    
    // opened from the menu show all regions
    if (query === "" ) {
        return;
    }

    const sections = document.querySelectorAll(".gallery-group");
    // loop based on filterGallery()
    sections.forEach(function(sec) {
        if (query.includes(sec.id)) {
            sec.style.display = "block";
        }
        else {
            sec.style.display = "none";
        }
    });
}

// run showRegion only on the gallery page 
if (document.getElementById("btn-all")) {
    showRegion();
}
// ---  End Home & Account Interactions ---

// Recommendations page 
//Recommendations image
const images = document.querySelectorAll(".Caard img");
//image zoom
images.forEach(function(image) {

    image.onclick = function() {

        if (image.style.transform === "scale(1.5)") {
            image.style.transform = "scale(1)";
        } 
        else {
            image.style.transform = "scale(1.5)";
        }

    };

});


// Landmark Articles page 
// Article Images
const articleImages = document.querySelectorAll(".article img");
// Image Zoom
articleImages.forEach(function(image) {

    image.onclick = function() {

        if (image.style.transform === "scale(1.5)") {
            image.style.transform = "scale(1)";
        }
        else {
            image.style.transform = "scale(1.5)";
        }
    };
});
// Back to Top Buton
if (document.querySelector(".article")) {

    const topBut = document.createElement("button");

 topBut.textContent = "Back to Top";
topBut.className = "topBut";

    document.body.appendChild(topBut);

    topBut.onclick = function() {

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });

    };

}


// --- Landmarks & Gallery Interactions ---

// Highlight clicked landmark card
var landmarkCards = document.querySelectorAll(".landmark-item");
landmarkCards.forEach(function(card) {
    card.onclick = function() {
        landmarkCards.forEach(function(item) {
            item.style.borderColor = "";
        });
        card.style.borderColor = "#9E5338";
    };
});

// Filter gallery sections by landmark id
function filterGallery(targetId, btnId) {
    var sections = document.querySelectorAll(".gallery-group");
    var buttons = document.querySelectorAll(".filter-btn");

    sections.forEach(function(sec) {
        if (targetId === "all" || sec.id === targetId) {
            sec.style.display = "block";
        } else {
            sec.style.display = "none";
        }
    });

    buttons.forEach(function(btn) {
        btn.className = "filter-btn";
    });

    var activeBtn = document.getElementById(btnId);
    if (activeBtn) {
        activeBtn.className = "filter-btn active";
    }
}

// Open image preview modal
function openGalleryModal(img) {
    var modal = document.getElementById("imageModal");
    var modalImg = document.getElementById("modalImg");
    var modalCaption = document.getElementById("modalCaption");

    if (modal && modalImg && modalCaption) {
        modal.style.display = "flex";
        modalImg.src = img.src;
        modalImg.alt = img.alt;
        modalCaption.textContent = img.alt;
    }
}

// Close image preview modal
function closeGalleryModal() {
    var modal = document.getElementById("imageModal");
    if (modal) {
        modal.style.display = "none";
    }
}

// Apply filter if page opened with #section hash
if (document.getElementById("btn-all")) {
    var currentHash = window.location.hash.replace("#", "");
    if (currentHash !== "") {
        filterGallery(currentHash, "btn-" + currentHash);
    }
}


//Contact Page and Landmark Events page JavaScript 



//A thank you mesage show up when submiting the contact form

const subbutton = document.querySelector(".submitButton");
const message = document.getElementById("whensub");
const theform = document.querySelector(".contactForm");

if (theform) {

    theform.addEventListener("submit", function (event) {
        event.preventDefault();

        message.style.display = "block";
        theform.reset();
    });

}


//Source https://www.w3schools.com/howto/howto_js_scroll_to_top.asp
//A back to the top button to go back up in the event page
let backupbutton = document.getElementById("backup");
window.onscroll = function() {
scrollFunction()
};


function scrollFunction() {
  if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
    backupbutton.style.display = "block";
  } else {
    backupbutton.style.display = "none";
  }
} 

function topFunction() {
  document.documentElement.scrollTop = 0;
}


const pics  = document.querySelectorAll(".cardImg");


//A code to show the status of the event
//Date() function for current date and time
const today = new Date();

document.querySelectorAll(".events figure").forEach((card) => {
    const start = new Date(card.dataset.start);
    const end = new Date(card.dataset.end);
    let status = "Upcoming";
    if (today > end) status = "Ended"; 

    else if (today >= start) status = "Ongoing"; 


const badge = document.createElement("span");
badge.className = "badge";
badge.textContent = status;
card.appendChild(badge);
});




function showArticle(id) {

    document.getElementById("farasan").style.display = "none";
    document.getElementById("desertrock").style.display = "none";
    document.getElementById("nujuma").style.display = "none";
    document.getElementById("shebara").style.display = "none";
    document.getElementById("wadilajab").style.display = "none";
    document.getElementById("alula").style.display = "none";

    document.getElementById(id).style.display = "block";

}

const articleId = window.location.hash.replace("#", "");

if (articleId) {
    showArticle(articleId);
}







