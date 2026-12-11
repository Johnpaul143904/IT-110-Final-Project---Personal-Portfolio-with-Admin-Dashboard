
<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import '../../css/portfolio.css';
import backgroundImage from '../../images/background.jpg';

interface Project {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
}

interface Profile {
    id: number;
    full_name: string;
    professional_title: string;
    introduction: string;
    profile_image: string | null;
    about_me: string;
    goals: string | null;
    personal_background: string | null;
    address: string | null;
    phone: string | null;
    email: string | null;
    facebook: string | null;
}

interface Hobby {
    id: number;
    name: string;
    icon: string;
}

defineProps<{
    profile: Profile;
    projects: Project[];
    hobbies: Hobby[];
}>();
</script>


<template>
    <Head title="My Portfolio" />

    <div class="portfolio-page">
        <nav class="navbar">
            <div class="logo">My Portfolio</div>

            <ul class="nav-links">

                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#Education">Experience</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>

        </nav>

        <main>
                

            <section class="profile" id="home":style="{backgroundImage: `url('${backgroundImage}')`}" >

                <img
                    :src="profile.profile_image
                        ? `/storage/${profile.profile_image}`
                        : '/images/profile.jpg'"
                    alt="Profile picture"
                />

                <p>Hello, I am</p>

                <h1>{{ profile.full_name }}</h1>

                <h2>{{ profile.professional_title }}</h2>

                <p>{{ profile.introduction }}</p>

                <a href="#about">Learn more</a>

            </section>

            <section class="about" id="about" >
                <h2 >About Me</h2>

                <section class="info-container">

                    <section class="info">
                        
                        <div class="biography">
                            <h3>Personal Biography</h3>

                            <p>{{ profile.about_me }}</p>
                        </div>

                        <div class="contact">
                            <h3>Contact</h3>

                            <ul>
                                <li class="location">
                                    <img
                                        src="/images/location.png"
                                        alt="Location"
                                        width="20"
                                        height="20"
                                    />

                                    <span style="white-space: pre-line;">
                                        {{ profile.address }}
                                    </span>
                                </li>

                                <li>
                                    <img
                                        src="/images/call.png"
                                        alt="Phone"
                                        width="20"
                                        height="20"
                                    />

                                    <span>{{ profile.phone }}</span>
                                </li>

                                <li class="link">
                                    <img
                                        src="/images/gmail.png"
                                        alt="Email"
                                        width="20"
                                        height="20"
                                    />

                                    <span>{{ profile.email }}</span>
                                </li>

                                <li v-if="profile.facebook" class="link">
                                    <img
                                        src="/images/facebook.png"
                                        alt="Facebook"
                                        width="20"
                                        height="20"
                                    />

                                    <span>{{ profile.facebook }}</span>
                                </li>
                            </ul>
                        </div>


                    </section>

                    <section class="info2">
                       
                        <div class="hobbies">
                            <h3>Hobbies and interests</h3>

                            <ul>
                                <li
                                    v-for="hobby in hobbies"
                                    :key="hobby.id"
                                >
                                    <img
                                        :src="hobby.icon"
                                        :alt="hobby.name"
                                        width="20"
                                        height="20"
                                    />

                                    <span>{{ hobby.name }}</span>
                                </li>
                            </ul>
                        </div>

                        <div class="goals">
                            <h3>Goals</h3>

                            <p>{{ profile.goals }}</p>
                        </div>

                        <div class="background">
                            <h3>Personal Background</h3>

                            <p>{{ profile.personal_background }}</p>
                        </div>
                    </section>

                    

                </section>
                <section class="skills-container" id="skills">
                    <h3>Skills</h3>
                    <div class="skills">
                        
                        <div class="card">

                            <img src="/images/HTML.png" alt="HTML" >

                            <p>Creasting webpage structure</p>

                        </div>

                        <div class="card">

                            <img src="/images/css.png" alt="CSS" >

                            <p>Styling and designing webpages</p>

                        </div>
                        <div class="card">

                            <img src="/images/SCRIPT.png" alt="JavaScript" >

                            <p>Creating interactive web experiences</p>

                        </div>
                        <div class="card">

                            <img src="/images/c.png" alt="C Programming language" >

                            <p>Basic programming and problem solving</p>

                        </div>
                        <div class="card">

                            <img src="/images/java.png" alt="Java" >

                            <p>Object-oriented programming</p>

                        </div>
                        <div class="card">

                            <img src="/images/python.png" alt="Python" >

                            <p>Basic scripting and programming</p>

                        </div>
                    </div>
                </section>
            </section>

            <section class="Projects" id="projects">

                <section class="project-container">

                    <h2 >Projects</h2>

                    <div class="projecto-card-container">
                    
                        <div class="project-card">

                            <img src="/images/Project1.png" alt="Project 1" width="300" height="200">

                            <h3>Project 1</h3>

                            <p class="description">This is a simple webpage that I created using HTML and CSS. It showcases my skills in web development and design.</p>

                            <p class="technologies">

                            <strong>Technologies:</strong> HTML, CSS, JavaScript, REST API
                            
                            </p>

                            <a href="#" class="project-button"  target="_blank">View Project</a>

                        </div>

                        <div class="project-card">

                            <img src="/images/Project2.png" alt="Project 2" width="300" height="200">

                            <h3>Project 2</h3>

                            <p class="description">This is a JavaScript project that demonstrates my ability to create interactive web experiences. It includes various features and functionalities.</p>

                            <p class="technologies">
                            <strong>Technologies:</strong> HTML, CSS, JavaScript, REST API
                            </p>

                            <a href="#" class="project-button"  target="_blank" >View Project</a>

                        </div>

                        <div class="project-card">

                            <img src="/images/Project3.png" alt="Project 3" width="300" height="200">

                            <h3>Project 3</h3>

                            <p class="description">This is a Python project that showcases my programming skills. It includes various algorithms and data structures.</p>

                            <p class="technologies">
                            <strong>Technologies:</strong> HTML, CSS, JavaScript, REST API
                            </p>

                            <a href="#" class="project-button" target="_blank">View Project</a>

                        </div>
                    </div>
                </section>

            </section>

            <section class="education" id="Education">
                
                <h2>Education & Experience</h2>

                <section class="table-container">

                    <table>

                        <thead>

                            <tr>
                                <th>Year</th>
                                <th>Education / Experience</th>
                                <th>Institution</th>
                                <th>Details</th>
                            </tr>

                        </thead>

                        <tbody>

                            <tr>

                                <td>2024 – Present</td>
                                <td>BS Information Technology</td>
                                <td>Caraga State University</td>
                                <td>Currently pursuing a bachelor's degree in IT.</td>
                            </tr>

                            <tr>
                                <td>2023 – 2024</td>
                                <td>Senior High School</td>
                                <td>Maguinda National High School</td>
                                <td>Completed senior high school education.</td>
                            </tr>

                            <tr>
                                <td>2018 – 2023</td>
                                <td>Junior High School</td>
                                <td>Maguinda National High School</td>
                                <td>Completed senior high school education.</td>
                            </tr>

                            <tr>
                                <td>2026</td>
                                <td>Web Development Projects</td>
                                <td>Academic Projects</td>
                                <td>Practiced HTML, CSS, JavaScript, and API integration.</td>
                            </tr>

                        </tbody>
                    </table>
                </section>
            </section>

            <section class="contact-container" id="contact">

                <h2>Contact Me</h2>

                <p class="contact-description">
                    Have a question or want to work together?
                    Feel free to send me a message.
                </p>

                <form class="contact-form" @submit.prevent>

                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter your full name"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email address"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            placeholder="Enter the subject"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="6"
                            placeholder="Write your message here..."
                            required
                        ></textarea>
                    </div>

                    <button type="submit" class="send-btn">
                        Send Message
                    </button>

                </form>

            </section>
        </main>

        <footer class="footer">
            <div class="footer-content">

                <p class="copyright">
                    &copy; 2026 My Portfolio.Thank you for visiting my personal portfolio!
                </p>

            </div>
        </footer>
    </div>
</template>