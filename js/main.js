let likeCountSpan = document.querySelector('.cartshop a span.likeCount');
let CartCountSpan = document.querySelector('.cartshop a span.CartCount');
let Likecounter  ,CartCount = 0;   
function addToHeart(el) {
    Likecounter++;
     window.localStorage.setItem("Heart", Likecounter);
     likeCountSpan.innerHTML = Likecounter;
}

Likecounter = window.localStorage.getItem("Heart");
likeCountSpan.innerHTML = Likecounter;

function addToCart(el) {
    CartCount++;
    CartCountSpan.innerHTML = CartCount;
    console.log(el)
}
let SpanIconCategory = document.querySelector('.click-classification span i');

function ShowCategory() {
    let category = document.querySelector('.category');
    if(category.style.display === "block") {
        category.style.display = "none";
        SpanIconCategory.classList.remove('bi-chevron-up');
        SpanIconCategory.classList.add('bi-chevron-down');
    }
    else {
        category.style.display = "block";
        SpanIconCategory.classList.remove('bi-chevron-down');
        SpanIconCategory.classList.add('bi-chevron-up')
    }

}
function selectCategory(ValueSelectCategroy) {
    let value = ValueSelectCategroy ;
    console.log(value);
}
function ShowSize() {
    let category = document.querySelector('.categorySize');
    if(category.style.display === "block") {
        category.style.display = "none";
        SpanIconCategory.classList.remove('bi-chevron-up');
        SpanIconCategory.classList.add('bi-chevron-down');
    }
    else {
        category.style.display = "block";
        SpanIconCategory.classList.remove('bi-chevron-down');
        SpanIconCategory.classList.add('bi-chevron-up')
    }

}
function selectCategory(ValueSelectCategroy) {
    let value = ValueSelectCategroy ;
    console.log(value);
}
