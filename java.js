  const inputValue=document.getElementById('fullname')
    //    const button=document.getElementById("regi")
      const clear=document.getElementById('clear')
     const form=document.querySelector('form')
     const regi=document.getElementById('regi')
   
    
      regi.addEventListener('click',(e)=>{
         if(!inputValue.value.includes(" ")){
          e.preventDefault()
        alert("please enter your full name")
        return
      }

            function check(){
                let selectDAte=new Date(document.getElementById("dob").value)
                let today=new Date()
                today.setHours(0,0,0,0)
            
      
      if(selectDAte>=today){
        e.preventDefault()
        alert("date of birth can not be today or in the future")
        document.getElementById("date").value=""
    
        }

        let minage =new Date()
        minage.setFullYear(minage.getFullYear() - 14)
          
      if(selectDAte>minage){
        alert("age must be at least 14 years")
           e.preventDefault()
        document.getElementById("dob").value=""

    
        }
      }
    
  
      
    check()
     clear.addEventListener('click',(e)=>{
        e.preventDefault()
      form.reset
    
    });

       const selectedsubjects = document.querySelectorAll('input[name="subject[]"]:checked');
    if (selectedsubjects.length < 8) {
     Event.preventDefault();
     alert("❌ please select at least 8 subject");
     return
    }

    })

 


