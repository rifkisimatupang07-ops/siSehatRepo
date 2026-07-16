document.addEventListener("DOMContentLoaded", function () {


    const form = document.getElementById('chatForm');

    const input = document.getElementById('message');

    const chatBody = document.getElementById('chatBody');

    const typingBox = document.getElementById('typingBox');



    if(!form){

        return;

    }




    function scrollBottom(){

        chatBody.scrollTop = chatBody.scrollHeight;

    }




    function getTime(){


        let date = new Date();



        return date.toLocaleTimeString('id-ID', {

            hour:'2-digit',

            minute:'2-digit'

        }) + ' WIB';


    }





    function escapeHtml(text){


        let div = document.createElement('div');


        div.textContent = text;


        return div.innerHTML;


    }





    function createUserBubble(message){


        let wrapper = document.createElement('div');


        wrapper.className = 'user-message';



        wrapper.innerHTML = `

            <div class="bubble">

                ${escapeHtml(message)}

                <div class="time">

                    ${getTime()}

                </div>

            </div>

        `;



        chatBody.appendChild(wrapper);


    }






    function createBotBubble(message){


        let wrapper = document.createElement('div');


        wrapper.className = 'bot-message';



        wrapper.innerHTML = `

            <div class="bubble">

                ${escapeHtml(message)}

                <div class="time">

                    ${getTime()}

                </div>

            </div>

        `;



        chatBody.appendChild(wrapper);


    }







    form.addEventListener('submit', function(e){



        e.preventDefault();



        let message = input.value.trim();




        if(message === ''){


            return;


        }




        createUserBubble(message);



        input.value = '';



        scrollBottom();




        typingBox.style.display = 'block';



        scrollBottom();





        fetch(form.action, {



            method:'POST',



            headers:{


                'Content-Type':'application/json',


                'Accept':'application/json',


                'X-CSRF-TOKEN':

                document.querySelector(

                    'input[name="_token"]'

                ).value


            },



            body:JSON.stringify({


                message:message


            })



        })





        .then(response => response.json())





        .then(data => {



            setTimeout(()=>{


                typingBox.style.display='none';




                if(data.bot){



                    createBotBubble(

                        data.bot.message

                    );



                }



                scrollBottom();



            },3000);





        })





        .catch(error => {



            typingBox.style.display='none';



            createBotBubble(

                'Maaf, terjadi gangguan. Silakan coba lagi.'

            );



            scrollBottom();



            console.error(error);



        });




    });







    input.addEventListener('keydown', function(e){



        if(e.key === 'Enter'){



            e.preventDefault();



            form.dispatchEvent(

                new Event('submit')

            );


        }


    });






    scrollBottom();



});