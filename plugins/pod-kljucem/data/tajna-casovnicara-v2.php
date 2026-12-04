<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "tajna-casovnicara",
  "version": 2,
  "title": {
    "sr": "Tajna časovničara",
    "en": "The Clockmaker’s Secret"
  },
  "story": {
    "sr": "Dva prstena otvaraju put do zaboravljenog ključa.",
    "en": "Two rings guard a forgotten key."
  },
  "hint": {
    "sr": "Uskladi prvo veći prsten, zatim manji.",
    "en": "Align the larger ring before the smaller ring."
  },
  "artifact": {
    "sr": "Zvezda časovničara",
    "en": "Clockmaker’s Star"
  },
  "difficulty": "medium",
  "material": "brass",
  "parts": [
    {
      "id": "screw",
      "type": "rotator",
      "appearance": "screw",
      "label": {
        "sr": "Mesingani šraf",
        "en": "Brass screw"
      },
      "position": [
        -0.8,
        0.1,
        -1.15
      ],
      "size": [
        0.4,
        0.4,
        0.15
      ],
      "max": 2,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {}
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        },
        {
          "id": "to-2-from-1",
          "from": 1,
          "to": 2,
          "requires": {}
        },
        {
          "id": "to-1-from-2",
          "from": 2,
          "to": 1,
          "requires": {}
        }
      ]
    },
    {
      "id": "ring",
      "type": "rotator",
      "label": {
        "sr": "Veliki prsten",
        "en": "Large ring"
      },
      "position": [
        -0.6,
        0.1,
        1.16
      ],
      "size": [
        0.65,
        0.65,
        0.18
      ],
      "max": 3,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {}
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        },
        {
          "id": "to-2-from-1",
          "from": 1,
          "to": 2,
          "requires": {}
        },
        {
          "id": "to-1-from-2",
          "from": 2,
          "to": 1,
          "requires": {}
        },
        {
          "id": "to-3-from-2",
          "from": 2,
          "to": 3,
          "requires": {}
        },
        {
          "id": "to-2-from-3",
          "from": 3,
          "to": 2,
          "requires": {}
        }
      ]
    },
    {
      "id": "dial",
      "type": "rotator",
      "label": {
        "sr": "Mali prsten",
        "en": "Small ring"
      },
      "position": [
        0.6,
        0.1,
        1.16
      ],
      "size": [
        0.5,
        0.5,
        0.18
      ],
      "max": 3,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "ring": 2
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        },
        {
          "id": "to-2-from-1",
          "from": 1,
          "to": 2,
          "requires": {
            "ring": 2
          }
        },
        {
          "id": "to-1-from-2",
          "from": 2,
          "to": 1,
          "requires": {}
        },
        {
          "id": "to-3-from-2",
          "from": 2,
          "to": 3,
          "requires": {
            "ring": 2
          }
        },
        {
          "id": "to-2-from-3",
          "from": 3,
          "to": 2,
          "requires": {}
        }
      ]
    },
    {
      "id": "key",
      "type": "removable",
      "label": {
        "sr": "Mesingani ključ",
        "en": "Brass key"
      },
      "position": [
        0,
        0.5,
        -1.15
      ],
      "size": [
        0.2,
        0.4,
        0.18
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "ring": 2,
            "dial": 3,
            "screw": 2
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ]
    },
    {
      "id": "lid",
      "type": "hinge",
      "label": {
        "sr": "Poklopac",
        "en": "Lid"
      },
      "position": [
        0,
        0.9,
        0
      ],
      "size": [
        2.8,
        0.18,
        2.05
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "key": 1
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ]
    }
  ],
  "win": {
    "lid": 1
  },
  "author": "Đorđe Cvjetan",
  "license": "Original procedural content; project license",
  "sources": [],
  "reviewed_on": "2026-12-04",
  "fiction": true,
  "practice": false,
  "inscription": {
    "sr": "Veliki prsten broji kazaljke. Mali broji strane trougla.",
    "en": "The large ring counts clock hands. The small ring counts a triangle’s sides."
  }
}
PUZZLE_JSON
, true);
