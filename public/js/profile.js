function showInputs(element) {
    element.style.display = 'block';
}

function hideInputs(element) {
    element.style.display = 'none';
}

async function applyBtnHandler() {
    const userProfileElement = document.querySelector('.user-profile');
    let userId = userProfileElement.dataset.userId;
    if (!userId) {
        alert('Error: user id not found');
        return;
    }

    const firstname = document.querySelector('.info-item_first-name__input').value; 
    const middlename = document.querySelector('.info-item_middle-name__input').value; 
    const lastname = document.querySelector('.info-item_last-name__input').value; 
    const gender = document.querySelector('.info-item_gender__input').value; 
    const email = document.querySelector('.info-item_email__input').value; 
    const phone = document.querySelector('.info-item_phone__input').value; 
    const birthday = document.querySelector('.info-item_birthday__input').value; 
    const avatar = document.querySelector('.info-item_avatar__input').files[0]; 

    const userData = {
        first_name: firstname,
        middle_name: middlename,
        last_name: lastname,
        gender: gender,
        email: email,   
        phone: phone,
        birth_date: birthday,
        avatar: avatar
    };

    try {
        const response = await fetch('/profile/' + userId + '/edit', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(userData)
        }).then(response => response.json())
        .then(result => {
            console.log('Success POST:', result);
        })
        .catch(error => {
            console.error('Error:', error.message);
        });
    } catch (error) {
        alert('Error: ' + error.message);
    }
}

async function deleteBtnHandler() {
    const userProfileElement = document.querySelector('.user-profile');
    let userId = userProfileElement.dataset.userId;
    if (!userId) {
        alert('Error: user id not found');
        return;
    }
    try {
        const response = await fetch('/profile/' + userId + '/delete', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        if (response.ok) {
            window.location.href = '/signup';
        } else {
            const data = await response.json();
            alert('Error: ' + (data.message || 'Failed to delete user'));
        }
    } catch (error) {
        alert('Error: ' + error.message);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    let isEditMode = false;
    const elements = document.querySelectorAll('[class$="__input"]');
    elements.forEach(element => {
        hideInputs(element);
    });

    const backBtn = document.querySelector('.btn-back');
    const editBtn = document.querySelector('.btn-edit');
    const applyBtn = document.querySelector('.btn-apply');
    const deleteBtn = document.querySelector('.btn-delete');
    const avatarLabel = document.querySelector('.label-avatar');
    const avatarInput = document.querySelector('.info-item_avatar__input');

    applyBtn.style.display = 'none';
    applyBtn.addEventListener('click', applyBtnHandler);
    deleteBtn.style.display = 'none';
    deleteBtn.addEventListener('click', deleteBtnHandler);


    editBtn.addEventListener('click', () => {
        if (isEditMode) {
            isEditMode = false;
            avatarLabel.style.display = 'none';
            avatarInput.style.display = 'none';
            applyBtn.style.display = 'none';
            deleteBtn.style.display = 'none';
            elements.forEach(element => {
                const hisLabel = document.querySelector('.' + element.className.replace('__input', '__p'));
                hisLabel.style.display = 'block';
                hideInputs(element);
            });
            backBtn.style.display = 'block'
            editBtn.innerHTML = `Edit profile`;
        }
        else {
            isEditMode = true;
            avatarLabel.style.display = 'block';
            avatarInput.style.display = 'block';
            applyBtn.style.display = 'block';
            deleteBtn.style.display = 'block';
            elements.forEach(element => {
                if (!element.className.includes('avatar')) {
                    const hisLabel = document.querySelector('.' + element.className.replace('__input', '__p'));
                    element.value = hisLabel.innerHTML;
                    hisLabel.style.display = 'none';
                }
                showInputs(element);
            });
            backBtn.style.display = 'none'
            editBtn.innerHTML = `< back`;
        }
    });
});