
const addCity = () => {
    console.log('start')
    const data = document.querySelector('#addCityInput');
    const exception=document.querySelector('#exceptions');
    if (data.value.trim().length === 0) {
        exception.textContent = 'Pole nie może być puste';
        return;
    }
    fetch( '/api/weather/' + encodeURIComponent(data.value))
        .then(r => window.location.reload())
        .catch(e => {
            exception.textContent = e
        })
}





const addNewCity= document.querySelector('#addCity');
addNewCity.addEventListener("click",addCity )
