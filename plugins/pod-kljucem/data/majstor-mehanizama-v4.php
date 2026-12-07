<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "majstor-mehanizama",
  "version": 4,
  "title": {
    "sr": "Majstorove ukrštene fioke",
    "en": "The master’s crossed drawers"
  },
  "story": {
    "sr": "Fioke u dva smera imaju zasebne bregove. Pratioci preko zajedničke poluge zadržavaju jedan hod dok drugi ne oslobodi put.",
    "en": "The drawers moving in two directions carry separate cams. Their followers share a slotted link that retains one stroke until the other clears it."
  },
  "hint": {
    "sr": "Prati oba brega i polugu između pratilaca. Smenjuj fioke da nijedan zaporni zub ne ostane u zahvatu.",
    "en": "Follow both cams and the link between their followers. Alternate the drawers to release both retaining dogs."
  },
  "artifact": {
    "sr": "Majstorski kompas",
    "en": "Maker’s compass"
  },
  "difficulty": "hard",
  "material": "wood",
  "parts": [
    {
      "id": "front",
      "label": {
        "sr": "Prednja fioka",
        "en": "Front drawer"
      },
      "type": "slider",
      "max": 2,
      "initial": 0,
      "position": [
        0,
        -0.38,
        1.13
      ],
      "size": [
        2.3,
        0.46,
        0.16
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {}
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        },
        {
          "id": "1-to-2",
          "from": 1,
          "to": 2,
          "requires": {}
        },
        {
          "id": "2-to-1",
          "from": 2,
          "to": 1,
          "requires": {}
        }
      ],
      "appearance": "drawer",
      "visual": {
        "face": "front",
        "motion": {
          "mode": "translate",
          "axis": "z",
          "travel": 0.75
        },
        "mark": "Ⅰ"
      }
    },
    {
      "id": "side",
      "label": {
        "sr": "Bočna fioka",
        "en": "Side drawer"
      },
      "type": "slider",
      "max": 2,
      "initial": 0,
      "position": [
        1.51,
        0.25,
        0
      ],
      "size": [
        1.6,
        0.45,
        0.16
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {}
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        },
        {
          "id": "1-to-2",
          "from": 1,
          "to": 2,
          "requires": {}
        },
        {
          "id": "2-to-1",
          "from": 2,
          "to": 1,
          "requires": {}
        }
      ],
      "appearance": "drawer",
      "visual": {
        "face": "right",
        "motion": {
          "mode": "translate",
          "axis": "x",
          "travel": 0.75
        },
        "mark": "Ⅱ"
      }
    },
    {
      "id": "pin",
      "label": {
        "sr": "Klin gornjeg postolja",
        "en": "Upper plinth pin"
      },
      "type": "removable",
      "max": 1,
      "initial": 0,
      "position": [
        0,
        0.65,
        1.14
      ],
      "size": [
        0.2,
        0.2,
        0.16
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "front": 2,
            "side": 2
          }
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {
            "front": 2,
            "side": 2
          }
        }
      ],
      "appearance": "bolt",
      "visual": {
        "face": "front",
        "motion": {
          "mode": "translate",
          "axis": "z",
          "travel": 0.15
        }
      }
    },
    {
      "id": "lid",
      "label": {
        "sr": "Poklopac komore",
        "en": "Chamber lid"
      },
      "type": "hinge",
      "max": 1,
      "initial": 0,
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
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "pin": 1
          }
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ],
      "appearance": "mechanism",
      "visual": {
        "face": "front",
        "mark": "",
        "motion": {
          "mode": "rotate",
          "axis": "x",
          "travel": -1.5,
          "pivot": [
            0,
            0,
            -1.02
          ]
        }
      }
    }
  ],
  "win": {
    "lid": 1
  },
  "author": "Đorđe Cvjetan",
  "license": "Original procedural content; project license",
  "sources": [
    "Original procedural design; principles researched, no third-party model or drawing copied."
  ],
  "reviewed_on": "2026-12-07",
  "fiction": true,
  "practice": false,
  "inscription": {
    "sr": "Prati vođice, oslonce i mesta na kojima se delovi dodiruju.",
    "en": "Follow the guides, supports and points where the parts meet."
  },
  "construction": {
    "shape": "pagoda",
    "finish": "ebony",
    "treasure": "compass",
    "marks": [
      "Ⅰ ↔ Ⅱ",
      "Ⅱ ↔ Ⅰ",
      "⌁"
    ],
    "assembly": "linked-v1"
  },
  "interlocks": [
    {
      "when": {
        "pin": 1
      },
      "requires": {
        "front": 2,
        "side": 2
      }
    },
    {
      "when": {
        "lid": 1
      },
      "requires": {
        "pin": 1
      }
    }
  ],
  "channels": [
    {
      "parts": [
        "front",
        "side"
      ],
      "cells": [
        [
          0,
          0
        ],
        [
          1,
          0
        ],
        [
          1,
          1
        ],
        [
          2,
          1
        ],
        [
          2,
          2
        ]
      ]
    }
  ]
}
PUZZLE_JSON
,true);
