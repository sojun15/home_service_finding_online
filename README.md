# Project Title: Home Serviceman Finding Through Online Platform

## Introduction
In today’s busy lifestyle, finding reliable home service providers such as electricians, plumbers, cleaners, or technicians is often difficult and time-consuming. The Home Serviceman Finding Through Online project is designed to solve this problem by providing a digital platform where users can easily post service-related jobs and connect with service providers.

This system helps users find home servicemen quickly, efficiently, and securely through an online dashboard.

## Objectives of the Project
The main objectives of this project are:
<ol>
<li>To create an online platform for finding home servicemen</li>
<li>To allow users to sign up and manage their accounts</li>
<li>To enable users to post home service jobs easily</li>
<li>To store and manage user and job data efficiently using a database</li>
<li>To make the job-finding process faster and more organized</li>
</ol>

## System Overview

The system is a web-based application where users must first register to access the main features. After successful registration and login, users can view existing jobs and post new service requests from their dashboard.

The system uses a database with two main tables:

i. User Table – stores signup information

ii. Job Table – stores posted job details

## Functional Requirements
4.1 User Registration (Sign Up)

Users must sign up to use the system

Required information may include name, phone number, and password

User data is securely stored in the database

4.2 User Dashboard

After successful signup and login, users can access their dashboard where they can:

View posted jobs

Post new home service jobs

Manage their activity within the system

4.3 Job Posting

Users can post job details such as:

Job title

Job description

Service type (plumber, electrician, etc.)

Location

Job data is stored in the job information table

## Database Design
5.1 User Table (Signup Data)

This table stores all registered user information.

Columns name:<br>
user_id<br>
full_name<br>
Phone Number<br>
Password

5.2 Job Post Information Table

This table stores all job-related data posted by users.

Columns name:<br>
post_id<br>
user_id (Foreign Key)<br>
work_type<br>
payment_type<br>
money<br>
Post Date