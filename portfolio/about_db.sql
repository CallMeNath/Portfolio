CREATE DATABASE portfolio;
USE portfolio;

CREATE TABLE about_details (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255),
    content TEXT,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO about_details (title, content) VALUES 
('Front End Developer Journey', 
'As a passionate Front End Developer, I specialize in creating responsive and user-friendly web interfaces. My journey in web development started with mastering HTML5, CSS3, and JavaScript, and has evolved to include modern frameworks and best practices.

Key Skills and Expertise:
• Responsive Web Design
• HTML5, CSS3, JavaScript
• UI/UX Best Practices
• Cross-browser Compatibility
• Performance Optimization
• Version Control (Git)

I believe in writing clean, maintainable code and staying updated with the latest web technologies. My approach combines technical expertise with creative problem-solving to deliver exceptional user experiences.

Current Focus:
• Exploring React.js and Vue.js
• Learning Progressive Web Apps
• Improving Web Accessibility
• Studying Advanced JavaScript Patterns

I''m always eager to take on new challenges and contribute to innovative web projects. Let''s connect and create something amazing together!');