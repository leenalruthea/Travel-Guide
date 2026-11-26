

// Slider next/previous logic (wrap-around idea) adapted from W3Schools:
// https://www.w3schools.com/howto/howto_js_slideshow.asp
// Changes: slides are stored in an array of objects and the page text is updated from it. let currentIndex =0;

let currentIndex = 0;
const slides = [
        {
            location: "AlUla",
            description: "alula description"
        },
        {
            location: "Diriyah",
            description: "Diriyah description"
        },
        {
            location: "Al Ahsa",
            description: "Al Ahsa description"
        },
        {
            location: "Riyadh",
            description: "Riyadh description"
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
    hlocation[0].textContent = currentSlide.location;
    mapCity[0].textContent = currentSlide.location;
    description[0].textContent = currentSlide.description;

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

//moves to the previous slide
function prevSlide (){
    currentIndex --;
    if (currentIndex < 0) {
        currentIndex = slides.length - 1;
    }
    show();
}

show(); 

// Recommendations page - Zoom Images

const images = document.querySelectorAll(".Caard img");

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


// Landmark Articles page - Zoom Images

const articleImages = document.querySelectorAll(".article img");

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


// Back to Top Button

if (document.querySelector(".article")) {

    const topBut = document.createElement("button");

    topBut.textContent = "Back to Top";

    document.body.appendChild(topBut);

    topBut.onclick = function() {

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });

    };

}
