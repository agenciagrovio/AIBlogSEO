# AI Blog & SEO WordPress Plugin

## Overview

AI Blog & SEO is a comprehensive WordPress plugin that automates SEO-optimized content creation using artificial intelligence. The plugin provides a complete dashboard for managing AI-generated blog content, campaign management, fictional author personas, and performance analytics. It integrates with multiple external APIs to create a powerful content automation workflow that can generate posts, manage publishing schedules, and track ROI metrics.

## User Preferences

Preferred communication style: Simple, everyday language.

## System Architecture

### Plugin Architecture
The plugin follows WordPress best practices with a modular structure:
- **Main Plugin File**: `ai-blog-seo.php` handles plugin initialization, activation/deactivation hooks
- **Autoloader System**: PSR-4 autoloading with namespace `AiBlogSeo\` mapped to the `includes/` directory
- **Admin Interface**: Separate admin classes handle different sections (dashboard, campaigns, authors, settings)
- **Public Interface**: Frontend functionality through `class-ai-blog-seo-public.php`
- **AI Integration Layer**: Dedicated classes for OpenRouter API client and content generation

### Database Design
Custom WordPress tables store plugin-specific data:
- `wp_ai_autores`: Stores fictional author personas with unique personalities
- `wp_ai_logs`: Tracks system activities and API usage
- `wp_ai_campanhas_meta`: Stores campaign metadata and configurations
- WordPress options table stores general plugin settings and API keys

### Frontend Technology Stack
- **CSS Framework**: Tailwind CSS (loaded via CDN) for responsive, utility-first styling
- **JavaScript**: Vanilla JavaScript with AJAX for dynamic interactions
- **Charts**: Chart.js for analytics and metrics visualization
- **UI Components**: Custom accordion components, progress bars, and metric cards

### AI Content Generation
- **Primary AI Provider**: OpenRouter API supporting multiple models (GPT-4, Claude, Gemini)
- **Content Types**: Blog posts with SEO optimization, image generation via DALL-E
- **Author Personas**: AI-driven fictional authors with distinct writing styles and personalities
- **Campaign Management**: Unified configuration system with 18 advanced sections for fine-tuned content generation

### External API Integrations
The plugin integrates with multiple third-party services:
- **Google APIs**: Sheets API for data import, Search Console for SEO metrics, Trends API for keyword research
- **Social Media**: X (Twitter) API v2 for hashtag analysis and sentiment tracking
- **Content Sources**: RSS feed integration for content inspiration
- **Proxy Support**: cURL-based proxy system for web scraping and competitor analysis

### Security Implementation
WordPress security standards are enforced throughout:
- **Nonces**: All admin forms and AJAX requests use WordPress nonces for CSRF protection
- **Capabilities**: User permission checks using WordPress capability system
- **Sanitization**: Input validation and sanitization for all user data
- **Secure API Communication**: OAuth implementation for Google services, secure token management

### Automation Features
- **Cron Jobs**: WordPress cron system handles scheduled post publishing
- **Campaign Automation**: Automated content generation based on predefined schedules
- **Metrics Tracking**: Real-time monitoring of content performance and ROI
- **Gamification**: Badge system and achievements to encourage user engagement

## External Dependencies

### Core Dependencies (Composer)
- **guzzlehttp/guzzle**: HTTP client for API communications and web requests
- **google/apiclient**: Official Google API client for Google services integration
- **league/csv**: CSV processing for data import/export functionality
- **firebase/php-jwt**: JWT token handling for secure API authentication

### External APIs and Services
- **OpenRouter API**: Primary AI service for content and image generation
- **Google Sheets API**: Data import and campaign management via spreadsheets
- **Google Search Console API**: SEO performance metrics and search data
- **Google Trends API**: Keyword research and trend analysis
- **X (Twitter) API v2**: Social media sentiment and hashtag analysis
- **RSS Feeds**: Content source integration using WordPress native feed functionality

### Frontend Libraries (CDN)
- **Tailwind CSS**: Utility-first CSS framework for responsive design
- **Chart.js**: Data visualization for analytics dashboard
- **Custom JavaScript**: Plugin-specific functionality for AJAX interactions and UI components

### Development Tools
- **PHP_CodeSniffer**: Code quality assurance following WordPress coding standards
- **Composer Scripts**: Automated code formatting and validation workflows