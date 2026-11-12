const form = document.getElementById('form');
const showbtn = document.getElementById('btn-show-form');
const sectionForm = document.getElementById('section-form');
const nameINP = document.getElementById('game-name');
const platINP = document.getElementById('game-platform');
const cancel = document.getElementById('btn-cancel-form');
const tbody = document.getElementById('table-games-body');
const submitbtn = document.getElementById('submitbtn');
const toast = document.querySelector('.successT');
const APIpath = "../backend/Controllers/gameController.php";
let toastTimer;

function showToast(message, isError = false){
    if (!toast) return;

    toast.textContent = message;
    toast.classList.toggle('bg-red-500', isError);
    toast.classList.toggle('bg-green-500', !isError);
    toast.classList.remove('hidden');

    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.add('hidden'), 3000);
}


function isLoading(isLoading){
    submitbtn.disabled = isLoading;
    submitbtn.textContent = isLoading ? "Saving..." : "Save";
}


class API{
    get(){
        fetch(APIpath)
        .then(res => {
            if (!res.ok) throw new Error('Unable to load games.');
            return res.json();
        })
        .then(games =>{
            tbody.innerHTML = '';
            games.forEach(game => {
                const row = document.createElement('tr');
                [game.id, game.name, game.platform].forEach(value => {
                    const cell = document.createElement('td');
                    cell.textContent = value;
                    row.appendChild(cell);
                });

                const actions = document.createElement('td');
                actions.innerHTML = '<button>EDIT</button><button>DELETE</button>';
                row.appendChild(actions);
                tbody.appendChild(row);
            });
        })
        .catch(error => {
            console.error(error);
            showToast(error.message || 'Unable to load games.', true);
        });
    }

    post(){
        fetch(APIpath, {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({
                name: nameINP.value,
                platform: platINP.value
            })
        })
        .then(async res => {
            const result = await res.json();
            if (!res.ok) {
                const error = new Error(result.message || 'Unable to save the game.');
                error.name = result.exception || 'Error';
                throw error;
            }
            return result;
        })
        .then(() => {
            form.reset();
            this.get();
            showToast('Game added successfully.');
        })
        .catch(error => {
            console.error(error);
            const message = error.name === 'InvalidArgumentException'
                ? error.message
                : (error.message || 'Unable to save the game.');
            showToast(message, true);
        })
        .finally(()=>{
            isLoading(false);
        });
    }
}
const APIobj = new API();
document.addEventListener("DOMContentLoaded",()=>{
    APIobj.get();
})
showbtn.addEventListener("click", ()=>{
    sectionForm.hidden = false;
})
cancel.addEventListener("click", ()=>{
    sectionForm.hidden = true;
    form.reset();
})
form.addEventListener("submit", (e)=>{
    e.preventDefault();
    isLoading(true);
    APIobj.post();
})
