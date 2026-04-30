<?php include '../../form/form 2/link.php'; ?>
<!DOCTYPE html >
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body id="elementToPrint">
    
    <div class="main">
        <h1 class="heading" id="name">NEAL
            CAFFREY</h1>

        <div class="headingtitle">example@example.com
            |
            Ph:
            <span id="phone"> (555) 555-5555</span>
            |
            Tel:
            <span id="othernumber"> (555) 555-5555</span>
            |
           <span id="address"> Nashville, TN 37204</span></div>


        <div>
            <h3 class="subheading">PROFESSIONAL SUMMARY
            </h3>
            <p id="prosum">Use this section as your “elevator pitch” - a concise explanation of why you're the right person for the
                job.
                Emphasize top skills (including personal traits that tell employers how you approach work), specific
                expertise,
                and any notable work experiences that match what the potential job needs. Keep this section to two to
                three sentences. For even more resume summary writing tips, see our article
                How to Write the Perfect
                Summary Section </p>

        </div>

        <div>
            <h3 class="subheading">skills</h3>
            <div class="container" contenteditable="true">
                <div class="item">
                    <ul>
                        <li> Review the job posting and pick out key skills.</li>

                        <li> Feature skills of your own that match these key
                            skills.</li>
                        <li>Your
                            resume format
                            determines how large your skills
                            section is — functional resumes will feature several
                            skill categories, while other formats feature less.</li>
                    </ul>
                </div>

                <div class="item">
                    <ul>
                        <li> Review the job posting and pick out key skills.</li>

                        <li> Feature skills of your own that match these key
                            skills.</li>
                        <li>Your
                            resume format
                            determines how large your skills
                            section is — functional resumes will feature several
                            skill categories, while other formats feature less.</li>
                    </ul>
                </div>

            </div>

            <div>
                <h3 class="subheading">work history</h3>

                <div class="containerwork" contenteditable="true">
                    <div class="itemwork">
                        Jun 2018
                        Current
                        <br>
                        <b>Position</b>
                        <br>
                        Company
                        -
                        Company City
                        ,
                        Company
                        State
                    </div>
                        <div class="itemwork">
                        <ul>
                            <li>Work backward, with your current or most recent job first.</li>

                            <li>Focus on major responsibilities and work achievements rather
                                than daily tasks.</li>

                            <li>Summarize your experience with three to five punchy bullet
                                points for each job listing.</li>
                        </ul>
                    </div>


                    <div class="itemwork">
                        <br>
                        Jun 2015
                        -
                        May 2018
                        <br>
                        <b>Position</b>
                        <br>
                        Company
                        -
                        Company City
                        ,
                        Company
                        State
                    </div>
                        <div class="itemwork">
                        <ul class="ulerror">
                            <li>Highlight skills and tasks that relate to the job you're applying to.</li>

                            <li>Use action verbs that give your achievements more power (e.g.,
                                “Managed team of 15 employees” instead of “Was responsible
                                for a team of 15 employees”).</li>

                            <li>Give your accomplishments more weight by using numbers and
                                metrics (e.g., Implemented new inventory processes that cut
                                overhead costs by 23%”).</li>
                        </ul>
                        <br>
                    </div>
                    


                    <div class="itemwork">
                        Jul 2012
                        -
                        Jun 2015
                        <br>
                        <b>Position</b>
                        <br>
                        Company
                        -
                        Company City
                        ,
                        Company
                        State
                    </div>
                        <div class="itemwork" >
                             <ul>

                            <li>If you're switching career fields, emphasize “transferable skills”
                                that make sense in the new job (for instance, if you previously
                                worked in a restaurant but did some administrative work, highlight
                                your administrative accomplishments if you're seeking an
                                administrative job).</li>

                            <li>Unless you're applying to a job that requires extensive
                                experience, limit your work history to the last ten years of your
                                career.</li>

                            <li>For more tips on writing the perfect work history section, visit our
                                page
                                Resume Work History Writing Tips</li>
                            </ul>
                        </div>

                    
                    
                </div>
            </div>

            <div>
                <h3 class="subheading">EDUCATION</h3>
               <b> Degree Obtained
                :</b>
               <span id="degree"> Field of Study</span><br>
                <span id="schlname">School Name</span>   |  <span id="schladr"> And State Where The School Is Located</span>

            </div>

            <div>
                <h3 class="subheading">CERTIFICATION</h3>
               <span id="certi"> Certification or Additional Training: Field of Study, School Name – City and state where the school is
                located</span>
            </div>


        </div>
    </div>
    
    <a href="#" onclick="window.print()" class="usethis">Print</a>



    <script>
        //getting values from session
        var name="<?php echo $_SESSION["name"]; ?>";
        var phone="<?php echo $_SESSION["phonenumber"]; ?>";
        var addr="<?php echo $_SESSION["address"]; ?>";
        var email="<?php echo $_SESSION["email"]; ?>";

        var Profsumry="<?php echo $_SESSION["Profsumry"]; ?>";
        var certi="<?php echo $_SESSION["certi"]; ?>";
        var degree="<?php echo $_SESSION["degree"]; ?>";
        var schlname="<?php echo $_SESSION["schlname"]; ?>";
        var schladr="<?php echo $_SESSION["schladr"]; ?>";
        var altno="<?php echo $_SESSION["altno"]; ?>";


        //placing in specific div
        document.getElementById("name").innerHTML= name;
        document.getElementById("phone").innerHTML=phone;
        document.getElementById("othernumber").innerHTML=altno;
        document.getElementById("address").innerHTML=addr;
        
        document.getElementById("certi").innerHTML= certi;
        document.getElementById("prosum").innerHTML= Profsumry;
        document.getElementById("degree").innerHTML= degree;
        document.getElementById("schlname").innerHTML= schlname;
        document.getElementById("schladr").innerHTML= schladr;

</script>



</body>

</html>