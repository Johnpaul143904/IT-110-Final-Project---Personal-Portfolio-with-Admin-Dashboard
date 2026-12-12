
<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import '../../css/portfolio.css';
import backgroundImage from '../../images/background.jpg';

interface Project {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
    image: string | null;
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

interface Skill {
    id: number;
    name: string;
    icon: string;
    description: string | null;
}

interface Experience {
    id: number;
    year: string;
    title: string;
    institution: string;
    details: string;
}

defineProps<{
    profile: Profile;
    projects: Project[];
    hobbies: Hobby[];
    skills: Skill[];
    experiences: Experience[];
}>();

const messageSent = ref(false);

const contactForm = useForm({
    name: '',
    email: '',
    subject: '',
    message: '',
});

function sendMessage() {
    messageSent.value = false;

    contactForm.post('/contact/messages', {
        preserveScroll: true,

        onSuccess: () => {
            contactForm.reset();
            messageSent.value = true;
        },
    });
}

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

                        <div
                            v-for="skill in skills"
                            :key="skill.id"
                            class="card"
                        >
                            <img
                                :src="skill.icon"
                                :alt="skill.name"
                            />

                            <h4>{{ skill.name }}</h4>

                            <p>{{ skill.description }}</p>
                        </div>

                        <p v-if="skills.length === 0">
                            No skills available yet.
                        </p>

                    </div>
                </section>
            </section>

            <section class="Projects" id="projects">

                <section class="project-container">

                    <h2>Projects</h2>

                    <div class="projecto-card-container">

                        <div
                            v-for="project in projects"
                            :key="project.id"
                            class="project-card"
                        >

                            <img
                                v-if="project.image"
                                :src="project.image"
                                :alt="project.title"
                            />

                            <div v-else class="project-placeholder">
                                No Image Available
                            </div>

                            <h3>{{ project.title }}</h3>

                            <p class="description">
                                {{ project.description }}
                            </p>

                            <p class="technologies">
                                <strong>Category:</strong>
                                {{ project.category }}
                            </p>

                            <a
                                v-if="project.project_url"
                                :href="project.project_url"
                                class="project-button"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                View Project
                            </a>

                        </div>

                        <p
                            v-if="projects.length === 0"
                            class="empty-projects"
                        >
                            No projects available yet.
                        </p>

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

                            <tr
                                v-for="experience in experiences"
                                :key="experience.id"
                            >
                                <td>{{ experience.year }}</td>

                                <td>{{ experience.title }}</td>

                                <td>{{ experience.institution }}</td>

                                <td>{{ experience.details }}</td>
                            </tr>

                            <tr v-if="experiences.length === 0">
                                <td colspan="4" style="text-align: center;">
                                    No experience records available yet.
                                </td>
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

                <form class="contact-form" @submit.prevent="sendMessage">

                    <!-- Success Message -->
                    <div
                        v-if="messageSent"
                        class="message-success"
                        role="status"
                    >
                        Your message has been sent successfully.
                        Thank you for contacting me!
                    </div>

                    <!-- Full Name -->
                    <div class="form-group">

                        <label for="name">Full Name</label>

                        <input
                            v-model="contactForm.name"
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter your full name"
                            maxlength="255"
                            required
                        >

                        <p
                            v-if="contactForm.errors.name"
                            class="form-error"
                        >
                            {{ contactForm.errors.name }}
                        </p>

                    </div>

                    <!-- Email Address -->
                    <div class="form-group">

                        <label for="email">Email Address</label>

                        <input
                            v-model="contactForm.email"
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email address"
                            maxlength="255"
                            required
                        >

                        <p
                            v-if="contactForm.errors.email"
                            class="form-error"
                        >
                            {{ contactForm.errors.email }}
                        </p>

                    </div>

                    <!-- Subject -->
                    <div class="form-group">

                        <label for="subject">Subject</label>

                        <input
                            v-model="contactForm.subject"
                            type="text"
                            id="subject"
                            name="subject"
                            placeholder="Enter the subject"
                            maxlength="255"
                            required
                        >

                        <p
                            v-if="contactForm.errors.subject"
                            class="form-error"
                        >
                            {{ contactForm.errors.subject }}
                        </p>

                    </div>

                    <!-- Message -->
                    <div class="form-group">

                        <label for="message">Message</label>

                        <textarea
                            v-model="contactForm.message"
                            id="message"
                            name="message"
                            rows="6"
                            placeholder="Write your message here..."
                            maxlength="5000"
                            required
                        ></textarea>

                        <p
                            v-if="contactForm.errors.message"
                            class="form-error"
                        >
                            {{ contactForm.errors.message }}
                        </p>

                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="send-btn"
                        :disabled="contactForm.processing"
                    >
                        {{
                            contactForm.processing
                                ? 'Sending Message...'
                                : 'Send Message'
                        }}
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