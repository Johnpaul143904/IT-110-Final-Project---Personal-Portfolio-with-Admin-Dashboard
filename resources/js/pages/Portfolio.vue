<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

import {
    Mail,
    Phone,
    MapPin,
    Globe,
    Link,
    ArrowUpRight,
    Send,
} from '@lucide/vue';

import '../../css/portfolio.css';
import backgroundImage from '../../images/background.jpg';

// ========================================
// INTERFACES
// ========================================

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

interface ContactLink {
    id: number;
    platform: string;
    label: string;
    value: string;
    icon: string | null;
    is_active: boolean;
    sort_order: number;
}

// ========================================
// PROPS FROM LARAVEL CONTROLLER
// ========================================

defineProps<{
    profile: Profile;
    projects: Project[];
    hobbies: Hobby[];
    skills: Skill[];
    experiences: Experience[];
    contactLinks: ContactLink[];
}>();

// ========================================
// CONTACT MESSAGE FORM
// ========================================

const messageSent = ref(false);

const contactForm = useForm({
    name: '',
    email: '',
    subject: '',
    message: '',
});

// Send message to the admin inbox
function sendMessage() {
    if (contactForm.processing) return;

    messageSent.value = false;

    contactForm.post('/contact/messages', {
        preserveScroll: true,

        onSuccess: () => {
            contactForm.reset();
            messageSent.value = true;
        },
    });
}

// ========================================
// CONTACT LINK HELPER FUNCTIONS
// ========================================

// Automatically select the contact icon
function getContactIcon(platform: string) {
    switch (platform) {
        case 'email':
            return Mail;

        case 'phone':
            return Phone;

        case 'location':
            return MapPin;

        case 'other':
            return Link;

        default:
            return Globe;
    }
}

// Generate safe and clickable contact links
function getContactHref(
    contact: ContactLink
): string | undefined {

    const value = contact.value.trim();

    if (!value) return undefined;

    // Email address
    if (contact.platform === 'email') {
        const validEmail =
            /^[^\s@?&#]+@[^\s@?&#]+\.[^\s@?&#]+$/;

        return validEmail.test(value)
            ? `mailto:${value}`
            : undefined;
    }

    // Phone number
    if (contact.platform === 'phone') {
        const phone = value.replace(/[\s().-]/g, '');

        return /^\+?\d+$/.test(phone)
            ? `tel:${phone}`
            : undefined;
    }

    // Location is displayed as plain text
    if (contact.platform === 'location') {
        return undefined;
    }

    // Social media and website URLs
    try {
        const url = new URL(value);

        if (
            url.protocol === 'https:' ||
            url.protocol === 'http:'
        ) {
            return url.href;
        }
    } catch {
        return undefined;
    }

    return undefined;
}

// Determine whether to open a new browser tab
function isExternalContact(contact: ContactLink): boolean {
    const href = getContactHref(contact);

    return href?.startsWith('https://')
        || href?.startsWith('http://')
        || false;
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

                            <li
                                v-for="contact in contactLinks"
                                :key="contact.id"
                            >

                                <component
                                    :is="getContactIcon(contact.platform)"
                                    :size="20"
                                    style="flex-shrink: 0;"
                                    aria-hidden="true"
                                />

                                <span style="white-space: pre-line;">
                                    {{ contact.value }}
                                </span>

                            </li>

                            <li v-if="contactLinks.length === 0">
                                No contact information available.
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

            <!-- PROJECTS SECTION -->
            <section class="Projects" id="projects">
                <section class="project-container">

                    <h2>Projects</h2>

                    <div class="projecto-card-container">

                        <!-- Project Card -->
                        <article
                            v-for="project in projects"
                            :key="project.id"
                            class="project-card"
                        >

                            <!-- Project Image -->
                            <div class="project-image">

                                <img
                                    v-if="project.image"
                                    :src="project.image"
                                    :alt="project.title"
                                    loading="lazy"
                                />

                                <div v-else class="project-placeholder">
                                    No Image Available
                                </div>

                            </div>

                            <!-- Project Information -->
                            <div class="project-content">

                                <!-- Category -->
                                <p class="project-category">
                                    {{ project.category }}
                                </p>

                                <!-- Title -->
                                <h3>{{ project.title }}</h3>

                                <!-- Description -->
                                <p class="description">
                                    {{ project.description }}
                                </p>

                                <!-- Project Link -->
                                <div
                                    v-if="project.project_url"
                                    class="project-footer"
                                >
                                    <a
                                        :href="project.project_url"
                                        class="project-button"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        <span>View Project</span>

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="18"
                                            height="18"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M7 17L17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </a>
                                </div>

                            </div>

                        </article>

                        <!-- Empty State -->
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

            <!-- CONTACT SECTION -->
            <section class="contact-container" id="contact">

                <h2>Contact Me</h2>

                <p class="contact-description">
                    Have a question or want to work together?
                    Feel free to reach out.
                </p>

                <div class="contact-layout">

                    <!-- LEFT SIDE: CONTACT LINKS -->
                    <div class="contact-links-panel">

                        <h3>Let's Connect</h3>

                        <p class="panel-description">
                            Connect with me through the following
                            contact channels and social media platforms.
                        </p>

                        <div class="contact-links-list">

                            <component
                                :is="getContactHref(contact) ? 'a' : 'div'"
                                v-for="contact in contactLinks"
                                :key="contact.id"
                                :href="getContactHref(contact)"
                                :target="isExternalContact(contact)
                                    ? '_blank'
                                    : undefined"
                                :rel="isExternalContact(contact)
                                    ? 'noopener noreferrer'
                                    : undefined"
                                class="contact-link-item"
                                :class="{
                                    'clickable-contact': getContactHref(contact)
                                }"
                            >

                                <!-- Contact Icon -->
                                <div class="contact-link-icon">

                                    <component
                                        :is="getContactIcon(contact.platform)"
                                        :size="22"
                                        aria-hidden="true"
                                    />

                                </div>

                                <!-- Contact Information -->
                                <div class="contact-link-details">

                                    <h4>{{ contact.label }}</h4>

                                    <p>{{ contact.value }}</p>

                                </div>

                                <!-- External Link Icon -->
                                <ArrowUpRight
                                    v-if="getContactHref(contact)"
                                    class="contact-link-arrow"
                                    :size="18"
                                    aria-hidden="true"
                                />

                            </component>

                            <!-- Empty State -->
                            <p
                                v-if="contactLinks.length === 0"
                                class="empty-contact-links"
                            >
                                No contact links available yet.
                                You can still send me a message.
                            </p>

                        </div>

                    </div>

                    <!-- RIGHT SIDE: MESSAGE FORM -->
                    <form
                        class="contact-form"
                        @submit.prevent="sendMessage"
                    >

                        <h3>Send a Message</h3>

                        <p class="panel-description">
                            Fill out the form below and I'll get back to you.
                        </p>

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
                                autocomplete="name"
                                required
                            />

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
                                autocomplete="email"
                                required
                            />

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
                            />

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

                            <Send :size="18" aria-hidden="true" />

                            {{
                                contactForm.processing
                                    ? 'Sending Message...'
                                    : 'Send Message'
                            }}

                        </button>

                    </form>

                </div>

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